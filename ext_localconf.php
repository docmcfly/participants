<?php
use Cylancer\Participants\Controller\AjaxConnectController;
use Cylancer\Participants\Controller\CommitmentSettingsController;
use Cylancer\Participants\Controller\ICalController;
use Cylancer\Participants\Controller\TimeOutManagementController;
use Cylancer\Participants\Controller\TaskForceOverviewController;
use Cylancer\Participants\Controller\DutyRosterController;
use Cylancer\Participants\Controller\PersonalDutyRosterController;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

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


ExtensionUtility::configurePlugin(
    'Participants',
    'CommitmentSettings',
    [
        CommitmentSettingsController::class => 'show, save'
    ],
    // non-cacheable actions
    [
        CommitmentSettingsController::class => 'show,save'
    ],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
);

ExtensionUtility::configurePlugin(
    'Participants',
    'TimeOutManagement',
    [
        TimeOutManagementController::class => ['list', 'delete', 'create']
    ],
    // non-cacheable actions
    [
        TimeOutManagementController::class => ['list', 'delete', 'create']
    ],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
);

ExtensionUtility::configurePlugin(
    'Participants',
    'TaskForceOverview',
    [
        TaskForceOverviewController::class => ['show']
    ],
    // non-cacheable actions
    [
        TaskForceOverviewController::class => ['show']
    ],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
);

ExtensionUtility::configurePlugin(
    'Participants',
    'DutyRoster',
    [
        DutyRosterController::class => [
            'show',
        ],
        AjaxConnectController::class => [
            'getEvents', // for the calendar view
        ],
        ICalController::class => [
            'downloadICal' 
        ]
    ],
    // non-cacheable actions
    [
        DutyRosterController::class => [
            'show',
        ],
        AjaxConnectController::class => [
            'getEvents', // for the calendar view
        ],
        ICalController::class => [
            'downloadICal'
        ],
    ],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
);

ExtensionUtility::configurePlugin(
    'Participants',
    'PersonalDutyRoster',
    [
        PersonalDutyRosterController::class => [
            'show',
            'setPersonalDutyRosterFilter',
        ],
        AjaxConnectController::class => [
            'setPresent',
            'getMembers',
        ],
        ICalController::class => [
            'downloadAllVisibleCalendarEntries',
            'downloadAllPromisedCalendarEntries',
            'downloadAllPromisedVisibleCalendarEntries',
            'downloadCalendarEntry',
        ]

    ],
    // non-cacheable actions
    [
        PersonalDutyRosterController::class => [
            'show',
            'setPersonalDutyRosterFilter',
        ],
        AjaxConnectController::class => [
            'setPresent',
            'getMembers',
        ],
        ICalController::class => [
            'downloadAllVisibleCalendarEntries',
            'downloadAllPromisedCalendarEntries',
            'downloadAllPromisedVisibleCalendarEntries',
            'downloadCalendarEntry',
        ]
    ],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
);


// Backend: keeps the duration of the event types consistent (see EventTypeDurationHook)
$GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['t3lib/class.t3lib_tcemain.php']['processDatamapClass'][] = \Cylancer\Participants\Hooks\EventTypeDurationHook::class;

// Backend: display field "duration of the event type" in the event form
$GLOBALS['TYPO3_CONF_VARS']['SYS']['formEngine']['nodeRegistry'][1796330609] = [
    'nodeName' => 'participantsDurationOfEventType',
    'priority' => 40,
    'class' => \Cylancer\Participants\Form\Element\DurationOfEventTypeElement::class,
];

// E-Mail-Templates (keys must be numeric, see TemplatedEmailFactory)
$GLOBALS['TYPO3_CONF_VARS']['MAIL']['templateRootPaths'][1796330607] = 'EXT:participants/Resources/Private/Templates/UpdatePersonalDutyRosterPlanningMail/';
$GLOBALS['TYPO3_CONF_VARS']['MAIL']['layoutRootPaths'][1796330607] = 'EXT:participants/Resources/Private/Layouts/UpdatePersonalDutyRosterPlanningMail/';
$GLOBALS['TYPO3_CONF_VARS']['MAIL']['templateRootPaths'][1796330608] = 'EXT:participants/Resources/Private/Templates/TommorrowsEventsReminderMail/';
$GLOBALS['TYPO3_CONF_VARS']['MAIL']['layoutRootPaths'][1796330608] = 'EXT:participants/Resources/Private/Layouts/TommorrowsEventsReminderMail/';
