<?php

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

return [
    'ctrl' => [
        'title' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.title',
        'label' => 'title',
        'label_userFunc' => \Cylancer\Participants\Domain\TCA\EventTca::class . '->computeTitle',
        'default_sortby' => 'date ASC, time ASC',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ],
        'iconfile' => 'EXT:participants/Resources/Public/Icons/tx_participants_domain_model_event_type.gif'
    ],
    'types' => [
        '1' => [
            'showitem' => ' canceled, event_type, public, date, full_day, open_end, time, duration_source, duration_info, duration_minutes, external_planning_link,'
                . '--div--;LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.tabGroupSettings, usergroups, show_public_usergroups, public_usergroups, '
                . '--div--;LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.tabDescription, description, show_public_description, public_description, '
        ]
    ],
    'columns' => [
        'title' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.title',
            'config' => [
                'type' => 'input'
            ]
        ],

        'crdate' => [
            'label' => 'crdate',
            'config' => [
                'type' => 'number',
            ]
        ],
        'tstamp' => [
            'label' => 'tstamp',
            'config' => [
                'type' => 'number',
            ]
        ],
        'event_type' => [
            'onChange' => 'reload',
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.eventType',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'foreign_table' => 'tx_participants_domain_model_eventtype',
                'foreign_table_where' => 'ORDER BY title',
                'required' => true
            ]
        ],

        'public' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.public',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    [
                        'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.public.option.public',
                        'value' => 1
                    ],
                    [
                        'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.public.option.internal',
                        'value' => 0
                    ],
                    [
                        'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.public.option.inherited',
                        'value' => 2
                    ]
                ],
                'default' => 2
            ]
        ],
        'canceled' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.canceled',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'dbType' => 'canceled'
            ]
        ],

        'date' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.date',
            'config' => [
                'type' => 'datetime',
                'format' => 'date',
                'dbType' => 'date',
                'default' => time()
            ]
        ],

        'full_day' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.fullDay',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => true
            ]
        ],

        'open_end' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.openEnd',
            'description'=> 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.openEnd.description',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => false
            ]
        ],

        'time' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.time',
            'config' => [
                'type' => 'datetime',
                'dbType' => 'time',
                'format' => 'time',
                'default' => '19:00:00',
            ]
        ],

        'duration_source' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.durationSource',
            'onChange' => 'reload',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    [
                        'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.durationSource.option.own',
                        'value' => 0
                    ],
                    [
                        'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.durationSource.option.inherited',
                        'value' => 1
                    ],
                ],
                'default' => 1
            ]
        ],
        // display only: the duration of the event type (no value is stored)
        'duration_info' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.durationInfo',
            'displayCond' => 'FIELD:duration_source:=:1',
            'config' => [
                'type' => 'user',
                'renderType' => 'participantsDurationOfEventType',
            ]
        ],
        'duration_minutes' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.durationMinutes',
            'displayCond' => 'FIELD:duration_source:=:0',
            'config' => [
                'type' => 'number',
                'default' => 180,
                'range' => ['lower' => 0, 'upper' => 40320],
                'valuePicker' => [
                    'items' => [
                        ['0:30 h', 30],
                        ['1:00 h', 60],
                        ['1:30 h', 90],
                        ['2:00 h', 120],
                        ['3:00 h', 180],
                        ['4:00 h', 240],
                        ['8:00 h', 480],
                        ['1 d', 1440],
                        ['7 d', 10080],
                        ['14 d', 20160],
                        ['28 d', 40320],
                    ],
                ],
            ]
        ],

        'description' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.description',
            'config' => [
                'type' => 'text',
                'enableRichtext' => true,
                'eval' => 'trim',
                'max' => 65535
            ]
        ],
        'show_public_description' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.showPublicDescription',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle'
            ]
        ],
        'public_description' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.publicDescription',
            'config' => [
                'type' => 'text',
                'enableRichtext' => true,
                'eval' => 'trim',
                'max' => 65535
            ]
        ],

        'usergroups' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.usergroups',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'fe_groups',
                'MM' => 'tx_participants_event_usergroup_mm'
            ]
        ],

        'show_public_usergroups' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.showPublicUsergroups',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'dbType' => 'show_public_usergroups'
            ]
        ],

        'public_usergroups' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.publicUsergroups',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'fe_groups',
                'MM' => 'tx_participants_event_publicusergroup_mm'
            ]
        ],
        'external_planning_link' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event.externalPlanningLink',
            'config' => [
                'type' => 'link',
                'allowedTypes' => ['page', 'url'],
                'nullable' => true,
                'required' => false,
                'default' =>  null,
            ]
        ],
    ]
];