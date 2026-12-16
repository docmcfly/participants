<?php

declare(strict_types=1);

namespace Cylancer\Participants\Form\Element;

use Cylancer\Participants\Utility\DurationUtility;
use TYPO3\CMS\Backend\Form\Element\AbstractFormElement;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;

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
 * Display field of the event: shows the duration of the selected event type (no value is stored).
 */
final class DurationOfEventTypeElement extends AbstractFormElement
{
    private const LL = 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.durationInfo';

    public function render(): array
    {
        $result = $this->initializeResultArray();
        $language = $this->getLanguageService();

        $selected = $this->data['databaseRow']['event_type'] ?? 0;
        $eventTypeUid = (int) (is_array($selected) ? ($selected[0] ?? 0) : $selected);
        $typeDuration = 0;
        if ($eventTypeUid > 0) {
            $typeDuration = (int) GeneralUtility::makeInstance(ConnectionPool::class)
                ->getConnectionForTable('tx_participants_domain_model_eventtype')
                ->select(['duration'], 'tx_participants_domain_model_eventtype', ['uid' => $eventTypeUid])
                ->fetchOne();
        }

        if ($eventTypeUid === 0) {
            $text = $language->sL(self::LL . '.noType');
        } elseif ($typeDuration > 0) {
            $text = DurationUtility::format($typeDuration);
        } else {
            $own = (int) ($this->data['databaseRow']['duration_minutes'] ?? 180);
            $text = sprintf($language->sL(self::LL . '.notSet'), DurationUtility::format($own));
        }

        $result['html'] = $this->wrapWithFieldsetAndLegend(
            '<div class="form-control-wrap"><span class="form-control-static">' . htmlspecialchars($text) . '</span></div>'
        );
        return $result;
    }
}
