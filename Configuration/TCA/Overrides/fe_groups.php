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

use \TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

$translationPath = 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_feGroups';

ExtensionManagementUtility::addTCAcolumns(
    'fe_groups',
    [
        'accronym' => [
            'label' => "$translationPath.acronym",
            'config' => [
                'type' => 'input',
                'max' => 30,
            ],
        ],
    ]
);

ExtensionManagementUtility::addToAllTCAtypes(
    'fe_groups',
    "--div--;$translationPath.tab_settings, accronym",
);
