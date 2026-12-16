<?php

use Cylancer\Participants\Task\PersonalDutyRosterPlanningTask;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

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

if (isset($GLOBALS['TCA']['tx_scheduler_task'])) {
    $translationPath = 'LLL:EXT:participants/Resources/Private/Language/locallang.xlf:task.personalDutyRosterPlanning.';

    $records = static fn(string $label, string $table, int $minItems, int $maxItems): array => [
        'label' => $label,
        'config' => [
            'type' => 'group',
            'allowed' => $table,
            'size' => $maxItems === 1 ? 1 : 5,
            'minitems' => $minItems,
            'maxitems' => $maxItems,
        ],
    ];
    $toggle = static fn(string $label): array => [
        'label' => $label,
        'config' => [
            'type' => 'check',
            'renderType' => 'checkboxToggle',
            'default' => 0,
        ],
    ];

    ExtensionManagementUtility::addTCAcolumns(
        'tx_scheduler_task',
        [
            'tx_participants_planning_storage' => $records($translationPath . 'planningStorageUid', 'pages', 1, 1),
            'tx_participants_duty_roster_storages' => $records($translationPath . 'dutyRosterStorageUids', 'pages', 1, 99),
            'tx_participants_user_storages' => $records($translationPath . 'feUserStorageUids', 'pages', 1, 99),
            'tx_participants_usergroup_storages' => $records($translationPath . 'feUsergroupStorageUids', 'pages', 1, 99),
            'tx_participants_specified_users' => $records($translationPath . 'specifiedUserUids', 'fe_users', 0, 999),
            'tx_participants_reset_users' => $toggle($translationPath . 'resetUsers'),
            'tx_participants_enable_reminder' => $toggle($translationPath . 'enableReminder'),
            'tx_participants_roster_page' => $records($translationPath . 'personalDutyRosterPageUid', 'pages', 1, 1),
            'tx_participants_site' => [
                'label' => $translationPath . 'siteIdentifier',
                'config' => [
                    'type' => 'select',
                    'renderType' => 'selectSingle',
                    'items' => [],
                    'itemsProcFunc' => PersonalDutyRosterPlanningTask::class . '->addSiteItems',
                    'required' => true,
                ],
            ],
        ]
    );

    $GLOBALS['TCA']['tx_scheduler_task']['columns']['tasktype']['config']['itemGroups']['participants']
        = 'LLL:EXT:participants/Resources/Private/Language/locallang_be.xlf:plugins.group.participants.name';

    ExtensionManagementUtility::addRecordType(
        [
            'label' => $translationPath . 'title',
            'description' => $translationPath . 'description',
            'value' => PersonalDutyRosterPlanningTask::class,
            'icon' => 'mimetypes-x-tx_scheduler_task_group',
            'group' => 'participants',
        ],
        '
            --div--;core.form.tabs:general,
                tasktype,
                task_group,
                description,
                tx_participants_planning_storage,
                tx_participants_duty_roster_storages,
                tx_participants_user_storages,
                tx_participants_usergroup_storages,
                tx_participants_specified_users,
                tx_participants_reset_users,
                tx_participants_enable_reminder,
                tx_participants_roster_page,
                tx_participants_site,
            --div--;core.form.tabs:timing,
                --palette--;;execution,
            --div--;core.form.tabs:access,
                disable,
            --div--;core.form.tabs:extended,',
        [],
        '',
        'tx_scheduler_task'
    );
}
