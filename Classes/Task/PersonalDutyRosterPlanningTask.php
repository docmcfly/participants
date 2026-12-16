<?php
namespace Cylancer\Participants\Task;

use Cylancer\Participants\Service\PersonalDutyRosterPlanningService;
use TYPO3\CMS\Core\Site\SiteFinder;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Scheduler\Task\AbstractTask;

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
class PersonalDutyRosterPlanningTask extends AbstractTask
{

    // ------------------------------------------------------
    // input fields
    public const PLANNING_STORAGE_UID = 'planningStorageUid';

    public int|string $planningStorageUid = 0;

    public const DUTY_ROSTER_STORAGE_UIDS = 'dutyRosterStorageUids';

    public array|string $dutyRosterStorageUids = [];
    private function getDutyRosterStorageUids(): array
    {
        if (is_string($this->dutyRosterStorageUids)) {
            $this->dutyRosterStorageUids = $this->intExplode($this->dutyRosterStorageUids);
        }
        return $this->dutyRosterStorageUids;
    }

    public const FE_USER_STORAGE_UIDS = 'feUserStorageUids';

    public array|string $feUserStorageUids = [];

    private function getFeUserStorageUids(): array
    {
        if (is_string($this->feUserStorageUids)) {
            $this->feUserStorageUids = $this->intExplode($this->feUserStorageUids);
        }
        return $this->feUserStorageUids;
    }

    public const FE_USERGROUP_STORAGE_UIDS = 'feUsergroupStorageUids';

    public array|string $feUsergroupStorageUids = [];
    private function getFeUsergroupStorageUids(): array
    {
        if (is_string($this->feUsergroupStorageUids)) {
            $this->feUsergroupStorageUids = $this->intExplode($this->feUsergroupStorageUids);
        }
        return $this->feUsergroupStorageUids;
    }

    public const SPECIFIED_USER_UIDS = 'specifiedUserUids';
    public array|string $specifiedUserUids = [];
    private function getSpecifiedUserUids(): array
    {
        if (is_string($this->specifiedUserUids)) {
            $this->specifiedUserUids = $this->intExplode($this->specifiedUserUids);
        }
        return $this->specifiedUserUids;
    }

    public const RESET_USERS = 'resetUsers';

    public bool|string $resetUser = false;

    public const ENABLE_REMINDER = 'enableReminder';

    public bool|string $enableReminder = '';

    public const PERSONAL_DUTY_ROSTER_PAGE_UID = 'personalDutyRosterPageUid';
    public int|string $personalDutyRosterPageUid = 0;

    public const SITE_IDENTIFIER = 'siteIdentifier';
    public string $siteIdentifier = '';


    public function execute(): bool
    {
        return GeneralUtility::makeInstance(PersonalDutyRosterPlanningService::class)->plan(
            (int)$this->planningStorageUid,
            $this->getDutyRosterStorageUids(),
            $this->getFeUserStorageUids(),
            $this->getFeUsergroupStorageUids(),
            $this->getSpecifiedUserUids(),
            (bool)$this->resetUser,
            (bool)$this->enableReminder,
            (int)$this->personalDutyRosterPageUid,
            $this->siteIdentifier
        );
    }

    private const FIELDS = [
        self::PLANNING_STORAGE_UID => 'tx_participants_planning_storage',
        self::DUTY_ROSTER_STORAGE_UIDS => 'tx_participants_duty_roster_storages',
        self::FE_USER_STORAGE_UIDS => 'tx_participants_user_storages',
        self::FE_USERGROUP_STORAGE_UIDS => 'tx_participants_usergroup_storages',
        self::SPECIFIED_USER_UIDS => 'tx_participants_specified_users',
        self::RESET_USERS => 'tx_participants_reset_users',
        self::ENABLE_REMINDER => 'tx_participants_enable_reminder',
        self::PERSONAL_DUTY_ROSTER_PAGE_UID => 'tx_participants_roster_page',
        self::SITE_IDENTIFIER => 'tx_participants_site',
    ];

    public function getTaskParameters(): array
    {
        return [
            self::FIELDS[self::PLANNING_STORAGE_UID] => (int)$this->planningStorageUid,
            self::FIELDS[self::DUTY_ROSTER_STORAGE_UIDS] => implode(',', $this->getDutyRosterStorageUids()),
            self::FIELDS[self::FE_USER_STORAGE_UIDS] => implode(',', $this->getFeUserStorageUids()),
            self::FIELDS[self::FE_USERGROUP_STORAGE_UIDS] => implode(',', $this->getFeUsergroupStorageUids()),
            self::FIELDS[self::SPECIFIED_USER_UIDS] => implode(',', $this->getSpecifiedUserUids()),
            self::FIELDS[self::RESET_USERS] => (int)(bool)$this->resetUser,
            self::FIELDS[self::ENABLE_REMINDER] => (int)(bool)$this->enableReminder,
            self::FIELDS[self::PERSONAL_DUTY_ROSTER_PAGE_UID] => (int)$this->personalDutyRosterPageUid,
            self::FIELDS[self::SITE_IDENTIFIER] => $this->siteIdentifier,
        ];
    }

    /**
     * Receives the database fields or, for tasks saved with version 5.x, the old property names.
     */
    public function setTaskParameters(array $parameters): void
    {
        $value = static fn(string $key, mixed $default): mixed
            => $parameters[$key] ?? $parameters[self::FIELDS[$key]] ?? $default;

        $this->planningStorageUid = (int)$value(self::PLANNING_STORAGE_UID, 0);
        $this->dutyRosterStorageUids = $this->toUidList($value(self::DUTY_ROSTER_STORAGE_UIDS, ''));
        $this->feUserStorageUids = $this->toUidList($value(self::FE_USER_STORAGE_UIDS, ''));
        $this->feUsergroupStorageUids = $this->toUidList($value(self::FE_USERGROUP_STORAGE_UIDS, ''));
        $this->specifiedUserUids = $this->toUidList($value(self::SPECIFIED_USER_UIDS, ''));
        // The property of version 5.x is named "resetUser", not "resetUsers"
        $this->resetUser = (bool)($parameters['resetUser'] ?? $value(self::RESET_USERS, false));
        $this->enableReminder = (bool)$value(self::ENABLE_REMINDER, false);
        $this->personalDutyRosterPageUid = (int)$value(self::PERSONAL_DUTY_ROSTER_PAGE_UID, 0);
        $this->siteIdentifier = (string)$value(self::SITE_IDENTIFIER, '');
    }

    private function toUidList(mixed $value): array
    {
        return is_array($value)
            ? array_map(intval(...), $value)
            : GeneralUtility::intExplode(',', (string)$value, true);
    }

    /**
     * itemsProcFunc of the site selector
     */
    public function addSiteItems(array &$parameters): void
    {
        foreach (GeneralUtility::makeInstance(SiteFinder::class)->getAllSites() as $identifier => $site) {
            $parameters['items'][] = ['label' => $identifier, 'value' => $identifier];
        }
    }

    public function getAdditionalInformation(): string
    {
        return 'Duty roster storage uids: ' . implode(',', $this->getDutyRosterStorageUids())
            . ' / planning storage uid: ' . $this->planningStorageUid
            . ' / frontend user storage uids: ' . implode(',', $this->getFeUserStorageUids())
            . ' / frontend user group storage uids: ' . implode(',', $this->getFeUsergroupStorageUids())
            . ' / specified user uids: ' . implode(',', $this->getSpecifiedUserUids())
            . ' / enable reminder: ' . (int)(bool)$this->enableReminder
            . ' / personal duty roster page uid: ' . $this->personalDutyRosterPageUid
            . ' / site identifier: ' . $this->siteIdentifier;
    }

    private function intExplode(string $value): array
    {
        return GeneralUtility::intExplode(',', $value, true);
    }
}
