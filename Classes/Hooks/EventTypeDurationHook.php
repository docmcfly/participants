<?php

declare(strict_types=1);

namespace Cylancer\Participants\Hooks;

use Cylancer\Participants\Utility\DurationUtility;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Messaging\FlashMessage;
use TYPO3\CMS\Core\Messaging\FlashMessageService;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Utility\MathUtility;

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
 * Keeps the duration of the event types consistent (DataHandler hook).
 *
 * - The real field "duration" is never taken over from the form. It is written only from the field
 *   "duration_new" (new event types, or event types which no event uses) or from the tab "Adjust events".
 * - The tab "Adjust events" changes the duration of an existing event type and can hold the events that
 *   inherit the duration at the old duration and set events with the new duration to "inherit".
 *
 * Nothing is rejected: unwanted values are dropped silently, so that the other input is saved.
 */
final class EventTypeDurationHook
{
    private const EVENT_TYPE = 'tx_participants_domain_model_eventtype';
    private const EVENT = 'tx_participants_domain_model_event';
    private const LL = 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.action';

    /** @var array<int, array{old: int, new: int, hold: bool, until: ?string, inherit: bool}> */
    private static array $pending = [];

    public static function hasEvents(int $eventTypeUid): bool
    {
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable(self::EVENT);
        $queryBuilder->getRestrictions()->removeAll();
        return (int) $queryBuilder
            ->count('uid')
            ->from(self::EVENT)
            ->where(
                $queryBuilder->expr()->eq('event_type', $queryBuilder->createNamedParameter($eventTypeUid, Connection::PARAM_INT)),
                $queryBuilder->expr()->eq('deleted', 0)
            )
            ->executeQuery()
            ->fetchOne() > 0;
    }

    public function processDatamap_postProcessFieldArray(string $status, string $table, $id, array &$fieldArray, DataHandler $dataHandler): void
    {
        if ($table !== self::EVENT_TYPE) {
            return;
        }
        $uid = MathUtility::canBeInterpretedAsInteger($id) ? (int) $id : 0;
        $isNew = $status === 'new' || $uid === 0;

        // never take over the real field from a request
        unset($fieldArray['duration']);

        // 1. field "duration_new": new event types, or event types which no event uses
        if (array_key_exists('duration_new', $fieldArray)) {
            if ($isNew || !self::hasEvents($uid)) {
                $duration = self::clamp((int) $fieldArray['duration_new']);
                $fieldArray['duration'] = $duration;
                $fieldArray['duration_new'] = $duration;
            } else {
                unset($fieldArray['duration_new']);
            }
        }

        // 2. tab "Adjust events" (only existing event types)
        $actionFields = ['transform_duration', 'transform_hold', 'transform_hold_until', 'transform_inherit'];
        $touched = array_intersect($actionFields, array_keys($fieldArray));
        if ($touched === []) {
            return;
        }
        $newDuration = self::clamp((int) ($fieldArray['transform_duration'] ?? 0), 0);
        $hold = !empty($fieldArray['transform_hold']);
        $inherit = !empty($fieldArray['transform_inherit']);
        $untilInput = $fieldArray['transform_hold_until'] ?? null;
        $until = null;
        if ($hold && $untilInput !== null && $untilInput !== '' && $untilInput !== 0) {
            if (is_int($untilInput) || (is_string($untilInput) && ctype_digit($untilInput))) {
                $until = date('Y-m-d', (int) $untilInput);
            } elseif (is_string($untilInput) && preg_match('/^\d{4}-\d{2}-\d{2}/', $untilInput)) {
                $until = substr($untilInput, 0, 10);
            } else {
                // never hold everything because of a date that cannot be read
                $this->flash($this->label('noDuration'), ContextualFeedbackSeverity::WARNING);
                $hold = false;
            }
        }

        // the action fields are never stored
        foreach ($touched as $field) {
            $fieldArray[$field] = $field === 'transform_hold_until' ? null : 0;
        }

        if ($isNew) {
            return;
        }
        if ($newDuration === 0) {
            if ($hold || $inherit) {
                $this->flash($this->label('noDuration'), ContextualFeedbackSeverity::WARNING);
            }
            return;
        }
        $old = (int) GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable(self::EVENT_TYPE)
            ->select(['duration'], self::EVENT_TYPE, ['uid' => $uid])
            ->fetchOne();
        $fieldArray['duration'] = $newDuration;
        $fieldArray['duration_new'] = $newDuration;
        self::$pending[$uid] = ['old' => $old, 'new' => $newDuration, 'hold' => $hold, 'until' => $until, 'inherit' => $inherit];
    }

    public function processDatamap_afterDatabaseOperations(string $status, string $table, $id, array $fieldArray, DataHandler $dataHandler): void
    {
        if ($table !== self::EVENT_TYPE || !MathUtility::canBeInterpretedAsInteger($id)) {
            return;
        }
        $uid = (int) $id;
        if (!isset(self::$pending[$uid])) {
            return;
        }
        $job = self::$pending[$uid];
        unset(self::$pending[$uid]);

        $held = 0;
        $inherited = 0;
        $connection = GeneralUtility::makeInstance(ConnectionPool::class)->getConnectionForTable(self::EVENT);
        $connection->transactional(function () use ($uid, $job, &$held, &$inherited): void {
            // order matters: first hold (old duration), then set to inherit (new duration)
            if ($job['hold'] && $job['old'] > 0 && $job['old'] !== $job['new']) {
                $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable(self::EVENT);
                $queryBuilder->getRestrictions()->removeAll();
                $queryBuilder->update(self::EVENT)
                    ->set('duration_source', 0)
                    ->set('duration_minutes', $job['old'])
                    ->where(
                        $queryBuilder->expr()->eq('event_type', $queryBuilder->createNamedParameter($uid, Connection::PARAM_INT)),
                        $queryBuilder->expr()->eq('duration_source', 1),
                        $queryBuilder->expr()->eq('deleted', 0)
                    );
                if ($job['until'] !== null) {
                    $queryBuilder->andWhere($queryBuilder->expr()->lt('date', $queryBuilder->createNamedParameter($job['until'])));
                }
                $held = (int) $queryBuilder->executeStatement();
            }
            if ($job['inherit']) {
                $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable(self::EVENT);
                $queryBuilder->getRestrictions()->removeAll();
                $inherited = (int) $queryBuilder->update(self::EVENT)
                    ->set('duration_source', 1)
                    ->where(
                        $queryBuilder->expr()->eq('event_type', $queryBuilder->createNamedParameter($uid, Connection::PARAM_INT)),
                        $queryBuilder->expr()->eq('duration_source', 0),
                        $queryBuilder->expr()->eq('duration_minutes', $queryBuilder->createNamedParameter($job['new'], Connection::PARAM_INT)),
                        $queryBuilder->expr()->eq('deleted', 0)
                    )
                    ->executeStatement();
            }
        });

        $message = sprintf(
            $this->label('result'),
            DurationUtility::format($job['old']),
            DurationUtility::format($job['new']),
            $held,
            $inherited
        );
        $dataHandler->log(self::EVENT_TYPE, $uid, 2, 0, 0, $message);
        $this->flash($message, ContextualFeedbackSeverity::OK);
    }

    private static function clamp(int $minutes, int $min = 1): int
    {
        return max($min, min(DurationUtility::MAX_MINUTES, $minutes));
    }

    private function label(string $key): string
    {
        $language = $GLOBALS['LANG'] ?? null;
        return $language !== null ? $language->sL(self::LL . '.' . $key) : $key;
    }

    private function flash(string $message, ContextualFeedbackSeverity $severity): void
    {
        GeneralUtility::makeInstance(FlashMessageService::class)
            ->getMessageQueueByIdentifier()
            ->addMessage(GeneralUtility::makeInstance(FlashMessage::class, $message, '', $severity, true));
    }
}
