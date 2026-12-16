<?php

declare(strict_types=1);

namespace Cylancer\Participants\Utility;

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
final class DurationUtility
{
    /** longest duration of an event: 28 days */
    public const MAX_MINUTES = 40320;

    /**
     * Writes minutes as "3:00 h", "2 d 3:00 h" or "28 d".
     */
    public static function format(int $minutes): string
    {
        $days = intdiv($minutes, 1440);
        $rest = $minutes % 1440;
        $time = intdiv($rest, 60) . ':' . str_pad((string) ($rest % 60), 2, '0', STR_PAD_LEFT) . ' h';
        if ($days === 0) {
            return $time;
        }
        return $days . ' d' . ($rest === 0 ? '' : ' ' . $time);
    }
}
