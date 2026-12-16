<?php

namespace Cylancer\Participants\Service;

use Cylancer\Participants\Domain\Model\Commitment;
use Cylancer\Participants\Domain\Model\Event;
use Cylancer\Participants\Domain\Model\FrontendUser;
use Cylancer\Participants\Domain\Model\FrontendUserGroup;
use Cylancer\Participants\Domain\PresentState;
use Cylancer\Participants\Domain\Repository\CommitmentRepository;
use Cylancer\Participants\Domain\Repository\EventRepository;
use Cylancer\Participants\Domain\Repository\FrontendUserGroupRepository;
use Cylancer\Participants\Domain\Repository\FrontendUserRepository;
use Psr\Http\Message\ServerRequestInterface;
use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;
use Symfony\Component\Mime\Address;
use TYPO3\CMS\Core\Core\SystemEnvironmentBuilder;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Mail\FluidEmail;
use TYPO3\CMS\Core\Mail\MailerInterface;
use TYPO3\CMS\Core\Mail\TemplatedEmailFactory;
use TYPO3\CMS\Core\Site\SiteFinder;
use TYPO3\CMS\Core\Utility\MailUtility;
use TYPO3\CMS\Extbase\Mvc\ExtbaseRequestParameters;
use TYPO3\CMS\Extbase\Persistence\PersistenceManagerInterface;
use TYPO3\CMS\Extbase\Persistence\Repository;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;

/**
 *
 * This file is part of the "Participants" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) 2025-2026 C. Gogolin <service@cylancer.net>
 *
 */

/**
 * Creates and updates the commitments and sends the mails (scheduler task).
 */
#[Autoconfigure(public: true)]
class PersonalDutyRosterPlanningService
{
    private const EXTENSION_NAME = 'Participants';

    private int $planningStorageUid = 0;
    private array $dutyRosterStorageUids = [];
    private array $feUserStorageUids = [];
    private array $feUsergroupStorageUids = [];
    private array $specifiedUserUids = [];
    private bool $resetUser = false;
    private bool $enableReminder = false;
    private int $personalDutyRosterPageUid = 0;
    private string $siteIdentifier = '';

    private array $frontendUserGroupStructure = [];
    private array $eventGroupAssociation = [];

    public function __construct(
        private readonly FrontendUserRepository $frontendUserRepository,
        private readonly FrontendUserGroupRepository $frontendUserGroupRepository,
        private readonly EventRepository $eventRepository,
        private readonly CommitmentRepository $commitmentRepository,
        private readonly FrontendUserService $frontendUserService,
        private readonly PersistenceManagerInterface $persistenceManager,
        private readonly ConnectionPool $connectionPool,
        private readonly SiteFinder $siteFinder,
        private readonly MailerInterface $mailer,
        private readonly TemplatedEmailFactory $emailFactory
    ) {
    }

    private function initialize(): void
    {
        $this->setStoragePages($this->frontendUserRepository, $this->feUserStorageUids);
        $this->setStoragePages($this->frontendUserGroupRepository, $this->feUsergroupStorageUids);
        $this->setStoragePages($this->eventRepository, $this->dutyRosterStorageUids);
        $this->setStoragePages($this->commitmentRepository, [$this->planningStorageUid]);

        $this->frontendUserGroupStructure = [];
        foreach ($this->frontendUserGroupRepository->findAll() as $userGroup) {
            $this->frontendUserGroupStructure[$userGroup->getUid()] = $this->frontendUserService->getSubGroups($userGroup);
        }
    }

    private function setStoragePages(Repository $repository, array $pageUids): void
    {
        $querySettings = $repository->createQuery()->getQuerySettings();
        $querySettings->setStoragePageIds($pageUids);
        $repository->setDefaultQuerySettings($querySettings);
    }

    private function validate(): bool
    {
        $valid = true;

        $valid &= $this->existsPage($this->planningStorageUid);
        $valid &= $this->existsPage($this->personalDutyRosterPageUid);
        $valid &= $this->isSiteIdentifierValid($this->siteIdentifier);
        foreach ($this->dutyRosterStorageUids as $dr) {
            $valid &= $this->existsPage($dr);
        }
        foreach ($this->feUserStorageUids as $p) {
            $valid &= $this->existsPage($p);
        }
        foreach ($this->feUsergroupStorageUids as $p) {
            $valid &= $this->existsPage($p);
        }
        foreach ($this->specifiedUserUids as $u) {
            $valid &= $this->isUserUidValid($u);
        }
        return (bool)$valid;
    }

    private function existsPage(int $pageUid): bool
    {
        $queryBuilder = $this->connectionPool
            ->getQueryBuilderForTable('pages');
        $uid = $queryBuilder
            ->select('uid')
            ->from('pages')
            ->where(
                $queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($pageUid))
            )
            ->andWhere(
                $queryBuilder->expr()->eq('deleted', $queryBuilder->createNamedParameter(0))
            )
            ->setMaxResults(1)
            ->executeQuery()
            ->fetchOne();
        return $uid === $pageUid;
    }


    private function isUserUidValid(int $uid): bool
    {
        return $this->frontendUserRepository->findByUid($uid) != null;
    }

    private function isSiteIdentifierValid(string $siteIdentifier): bool
    {
        try {
            $this->siteFinder->getSiteByIdentifier($siteIdentifier);
        } catch (\Exception $e) {
            return false;
        }
        return true;
    }



    private function calculatePlanningPresent(FrontendUser $user, Event $event): bool
    {

        /** @var FrontendUserGroup $ug   */
        if (!array_key_exists($event->getUid(), $this->eventGroupAssociation)) {

            $this->eventGroupAssociation[$event->getUid()] = array_merge(
                //
                array_map('\Cylancer\Participants\Service\FrontendUserService::getUid', $event->getUsergroups()->toArray()),
                //
                array_map('\Cylancer\Participants\Service\FrontendUserService::getUid', $event->getEventType()
                    ->getUsergroups()
                    ->toArray())
            );
        }
        /**
         * 1. iterate over all user groups
         * 2. get the path of the user group to the root (over the subgroups)
         * 3. has the event groups and the user group path an intersect: return true...
         */
        foreach ($user->getUsergroup() as $ug) {
            if (!empty(array_intersect($this->frontendUserGroupStructure[$ug->getUid()], $this->eventGroupAssociation[$event->getUid()]))) {
                return true;
            }
        }
        return false;
    }

    /**
     * The answer of a commitment after the planning.
     *
     * The planning only ever sets "present" by itself, and only for users who apply the planning data,
     * are planned for the event and have no time out on that day. "Not present" is a statement of the
     * user and is never overwritten. In all other cases the answer stays as it is.
     */
    public static function calculatePresentState(int $current, bool $planned, bool $applyPlanningData, bool $hasTimeOut): int
    {
        if ($applyPlanningData && $planned && !$hasTimeOut && $current !== PresentState::NOT_PRESENT) {
            return PresentState::PRESENT;
        }
        return $current;
    }

    /**
     * Read from the database, because the Extbase model does not know the "deleted" flag.
     */
    private function isCanceledHiddenOrDeleted(int $eventUid): bool
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('tx_participants_domain_model_event');
        $queryBuilder->getRestrictions()->removeAll();
        $row = $queryBuilder
            ->select('canceled', 'hidden', 'deleted')
            ->from('tx_participants_domain_model_event')
            ->where($queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($eventUid, Connection::PARAM_INT)))
            ->executeQuery()
            ->fetchAssociative();

        return $row !== false && ($row['canceled'] || $row['hidden'] || $row['deleted']);
    }

    private function hasTimeOut(FrontendUser $user, Event $event): bool
    {
        $day = $event->getDate()->format('Y-m-d');
        // time outs are stored in their own folder, therefore no storage page restriction
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('tx_participants_domain_model_timeout');
        return (int) $queryBuilder
            ->count('uid')
            ->from('tx_participants_domain_model_timeout')
            ->where(
                $queryBuilder->expr()->eq('user', $queryBuilder->createNamedParameter($user->getUid(), Connection::PARAM_INT)),
                $queryBuilder->expr()->lte('from', $queryBuilder->createNamedParameter($day)),
                $queryBuilder->expr()->gte('until', $queryBuilder->createNamedParameter($day))
            )
            ->executeQuery()
            ->fetchOne() > 0;
    }

    private function eventReminder(): void
    {
        $reminderUsers = [];
        /** @var Event $event **/
        foreach ($this->eventRepository->findTomorrowsEvents() as $event) {
            foreach ($this->commitmentRepository->getEventCommitments(PresentState::PRESENT, $this->planningStorageUid, $event->getUid()) as $frontendUserUid => $data) {

                /** @var FrontendUser $frontendUser **/
                $frontendUser = $this->frontendUserRepository->findByUid($frontendUserUid);
                if ($frontendUser->getPersonalDutyEventReminder()) {
                    $reminderUsers[$frontendUserUid]['user'] = $frontendUser;
                    $reminderUsers[$frontendUserUid]['events'][] = $event;
                }
            }
        }
        foreach ($reminderUsers as $frontendUserUid => $data) {
            $frontendUser = $data['user'];
            if (filter_var($frontendUser->getEmail(), FILTER_VALIDATE_EMAIL)) {
                $fluidEmail = $this->emailFactory->createFromRequest($this->createRequest());
                $fluidEmail
                    ->to(new Address($frontendUser->getEmail(), $frontendUser->getFirstName() . ' ' . $frontendUser->getLastName()))
                    ->from(new Address(MailUtility::getSystemFromAddress(), LocalizationUtility::translate('task.personalDutyRosterPlanning.reminderMail.senderName', self::EXTENSION_NAME)))
                    ->subject(LocalizationUtility::translate('task.personalDutyRosterPlanning.reminderMail.subject', self::EXTENSION_NAME))
                    ->format(FluidEmail::FORMAT_BOTH) // send HTML and plaintext mail
                    ->setTemplate('TommorrowsEventsReminderMail')
                    ->assign('user', $frontendUser)
                    ->assign('events', $data['events'])
                    ->assign('pageUid', $this->personalDutyRosterPageUid)
                ;
                $this->mailer->send($fluidEmail);
            }
        }
    }

    private function createRequest(): ServerRequestInterface
    {
        $site = $this->siteFinder->getSiteByIdentifier($this->siteIdentifier);

        return (new ServerRequest($site->getBase(), 'GET'))
            ->withAttribute('applicationType', SystemEnvironmentBuilder::REQUESTTYPE_FE)
            ->withAttribute('site', $site)
            ->withAttribute('extbase', new ExtbaseRequestParameters());
    }

    public function plan(
        int $planningStorageUid,
        array $dutyRosterStorageUids,
        array $feUserStorageUids,
        array $feUsergroupStorageUids,
        array $specifiedUserUids,
        bool $resetUser,
        bool $enableReminder,
        int $personalDutyRosterPageUid,
        string $siteIdentifier
    ): bool {
        $this->planningStorageUid = $planningStorageUid;
        $this->dutyRosterStorageUids = $dutyRosterStorageUids;
        $this->feUserStorageUids = $feUserStorageUids;
        $this->feUsergroupStorageUids = $feUsergroupStorageUids;
        $this->specifiedUserUids = $specifiedUserUids;
        $this->resetUser = $resetUser;
        $this->enableReminder = $enableReminder;
        $this->personalDutyRosterPageUid = $personalDutyRosterPageUid;
        $this->siteIdentifier = $siteIdentifier;
        $this->eventGroupAssociation = [];
        $this->initialize();
        if ($this->validate()) {
            $now = new \DateTime();


            $users = [];
            if (count($this->specifiedUserUids) == 0) {
                $users = $this->frontendUserRepository->findAll();
            } else {
                foreach ($this->specifiedUserUids as $uid) {
                    $users[] = $this->frontendUserRepository->findByUid($uid);
                }
            }

            foreach ($users as $u) {
                $inserts = [];
                $updates = [];
                $canceled = [];

                // update
                foreach ($this->commitmentRepository->findExistsFutureCommitments($u->getUid(), $this->planningStorageUid, $this->dutyRosterStorageUids) as $uids) {
                    /** @var Commitment $c */
                    $c = $this->commitmentRepository->findByUid($uids['commitment']);
                    if ($c === null) {
                        continue; // the commitment itself is deleted or hidden
                    }

                    $eventUid = (int) $uids['event'];
                    $eventIsOff = $this->isCanceledHiddenOrDeleted($eventUid);

                    /** @var Event $e */
                    $e = $eventIsOff
                        ? $this->eventRepository->findByUidIncludingRemoved($eventUid)
                        : $this->eventRepository->findByUid($eventUid);

                    if ($e != null && $e->getDatetime() > $now) {
                        /** @var FrontendUser $u */
                        $planningPresent = !$eventIsOff && !$u->isOffDuty() && $this->calculatePlanningPresent($u, $e);

                        if ($eventIsOff) {
                            // inform everybody who accepted; the answer becomes "unknown", so this happens only once
                            if ($c->getPresent() === PresentState::PRESENT) {
                                $canceled[] = $c;
                                $c->setPresent(PresentState::UNKNOWN);
                            }
                            if ($this->resetUser) {
                                $c->setPresent(PresentState::UNKNOWN);
                            }
                            $c->setEvent($e); // <-- for the template
                            $c->setPresentDefault(false);
                            $this->commitmentRepository->update($c);
                        } else if ($this->resetUser || $c->getPresentDefault() != $planningPresent) {
                            // a reset works like a new commitment: the previous answer is discarded
                            $present = self::calculatePresentState(
                                $this->resetUser ? PresentState::UNKNOWN : $c->getPresent(),
                                $planningPresent,
                                (bool) $u->getApplyPlanningData(),
                                $this->hasTimeOut($u, $e)
                            );
                            // the user is informed about a changed planning and about every changed answer
                            if (($c->getPresent() === PresentState::UNKNOWN) || (($c->getPresent() === PresentState::PRESENT) xor $planningPresent) || $present !== $c->getPresent()) {
                                $updates[] = $c;
                            }
                            $c->setPresentDefault($planningPresent);
                            $c->setPresent($present);
                            $this->commitmentRepository->update($c);
                        }
                    }
                }

                // create
                foreach ($this->commitmentRepository->findMissingCommitmentsOf($u->getUid(), $this->planningStorageUid, $this->dutyRosterStorageUids) as $eventUid) {
                    /** @var Event $e */
                    $e = $this->eventRepository->findByUid($eventUid);
                    if ($e != null) {
                        /**
                         *
                         * @var Commitment $c
                         */
                        $c = new Commitment();

                        if ($e->getDateTime() > $now) {
                            $c->setEvent($e);
                            $c->setUser($u);
                            // nobody is planned for a canceled event
                            $planningPresent = !$e->getCanceled() && !$u->isOffDuty() && $this->calculatePlanningPresent($u, $e);

                            $c->setPresent(self::calculatePresentState(
                                PresentState::UNKNOWN,
                                $planningPresent,
                                (bool) $u->getApplyPlanningData(),
                                $this->hasTimeOut($u, $e)
                            ));
                            $c->setPresentDefault($planningPresent);
                            $c->setPid($this->planningStorageUid);
                            $this->commitmentRepository->add($c);
                            if ($c->getPresentDefault()) {
                                $inserts[] = $c;
                            }
                        }
                    }
                }

                if ($u->getInfoMailWhenPersonalDutyRosterChanged()) {
                    $this->sendInfoMail($u, $inserts, $updates, $canceled);
                }
            }

            $this->persistenceManager->persistAll();

            if ($this->enableReminder) {
                $this->eventReminder();
            }

            return true;
        } else {
            return false;
        }
    }

    private function sendInfoMail(FrontendUser $user, array $inserts, array $updates, array $canceled): void
    {
        if (filter_var($user->getEmail(), FILTER_VALIDATE_EMAIL) && (!empty($inserts) || !empty($updates) || !empty($canceled))) {


            $fluidEmail = $this->emailFactory->createFromRequest($this->createRequest());
            $fluidEmail
                ->to(new Address($user->getEmail(), $user->getFirstName() . ' ' . $user->getLastName()))
                ->from(new Address(MailUtility::getSystemFromAddress(), LocalizationUtility::translate('task.personalDutyRosterPlanning.updateMail.senderName', self::EXTENSION_NAME)))
                ->subject(LocalizationUtility::translate('task.personalDutyRosterPlanning.updateMail.subject', self::EXTENSION_NAME))
                ->format(FluidEmail::FORMAT_BOTH) // send HTML and plaintext mail
                ->setTemplate('UpdatePersonalDutyRosterPlanningMail')
                ->assign('user', $user)
                ->assign('pageUid', $this->personalDutyRosterPageUid)
            ;
            if (!empty($inserts)) {
                $fluidEmail->assign('inserts', $inserts);
            }
            if (!empty($updates)) {
                $fluidEmail->assign('updates', $updates);
            }
            if (!empty($canceled)) {
                $fluidEmail->assign('canceled', $canceled);
            }
            $this->mailer->send($fluidEmail);
        }
    }
}
