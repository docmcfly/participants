<?php

defined('TYPO3') || die('Access denied.');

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

$GLOBALS['TCA']['tt_content']['columns']['CType']['config']['itemGroups']['participants']
    = 'LLL:EXT:participants/Resources/Private/Language/locallang_be.xlf:plugins.group.participants.name';