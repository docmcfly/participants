<?php

declare(strict_types=1);

namespace Cylancer\Participants\Updates;

use Cylancer\Participants\Utility\DurationUtility;
use TYPO3\CMS\Core\Attribute\UpgradeWizard;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Upgrades\UpgradeWizardInterface;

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
 * Converts the old duration of the events (hours, column "duration") into minutes ("duration_minutes").
 * Afterwards the old column is set to 0; "greater than 0" marks the events which are not converted yet.
 * Run it directly after the database comparison. Events keep their own duration; the event types get
 * their duration afterwards in the tab "Adjust events".
 */
#[UpgradeWizard('participantsEventDuration')]
final class EventDurationUpgradeWizard implements UpgradeWizardInterface
{
    private const EVENT = 'tx_participants_domain_model_event';

    public function __construct(private readonly ConnectionPool $connectionPool)
    {
    }

    public function getTitle(): string
    {
        return 'Participants: convert the duration of the events into minutes';
    }

    public function getDescription(): string
    {
        return 'Converts the duration of the events from hours into minutes (at most 28 days). '
            . 'Run it directly after the database comparison. Create a backup of the database first: '
            . 'the old values in hours are set to 0.';
    }

    public function updateNecessary(): bool
    {
        return $this->countOpenEvents() > 0;
    }

    public function getPrerequisites(): array
    {
        return [];
    }

    public function executeUpdate(): bool
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable(self::EVENT);
        $queryBuilder->getRestrictions()->removeAll();
        // deleted and hidden events are converted, too (they can be restored)
        $queryBuilder
            ->update(self::EVENT)
            ->set(
                'duration_minutes',
                'CASE WHEN duration * 60 > ' . DurationUtility::MAX_MINUTES . ' THEN ' . DurationUtility::MAX_MINUTES . ' ELSE duration * 60 END',
                false
            )
            ->set('duration', 0)
            ->where($queryBuilder->expr()->gt('duration', 0))
            ->executeStatement();
        return true;
    }

    private function countOpenEvents(): int
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable(self::EVENT);
        $queryBuilder->getRestrictions()->removeAll();
        return (int) $queryBuilder
            ->count('uid')
            ->from(self::EVENT)
            ->where($queryBuilder->expr()->gt('duration', 0))
            ->executeQuery()
            ->fetchOne();
    }
}
