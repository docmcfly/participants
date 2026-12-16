<?php
namespace Cylancer\Participants\Domain\TCA;

use Cylancer\Participants\Hooks\EventTypeDurationHook;
use TYPO3\CMS\Backend\Utility\BackendUtility;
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
class EventTypeTca
{

    public function computeTitleDescription(&$parameters)
    {
        $record = BackendUtility::getRecord($parameters['table'], $parameters['row']['uid']);
        if ($record != null) {
            $description = isset($record['description']) ? strip_tags($record['description']) : '';
            if (strlen($description) > 24) {
                $description = substr($description, 0, 24) . '…';
            }
            $parameters['title'] = $record['title'] . (trim($description) == '' ? '' : ' (' . $description . ')');
        }
    }

    /**
     * Display condition: the duration can be edited for new event types and while no event uses the event type.
     */
    public function isDurationEditable(array $parameters): bool
    {
        $uid = $parameters['record']['uid'] ?? null;
        if (!MathUtility::canBeInterpretedAsInteger($uid)) {
            return true; // new record
        }
        return !EventTypeDurationHook::hasEvents((int) $uid);
    }

    /**
     * Display condition: the opposite of isDurationEditable (read only display of the duration).
     */
    public function isDurationLocked(array $parameters): bool
    {
        return !$this->isDurationEditable($parameters);
    }
}
