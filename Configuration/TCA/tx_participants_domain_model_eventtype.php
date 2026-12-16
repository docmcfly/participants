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
        'title' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.title',
        'label' => 'title',
        'label_userFunc' => \Cylancer\Participants\Domain\TCA\EventTypeTca::class . '->computeTitleDescription',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'delete' => 'deleted',
        'iconfile' => 'EXT:participants/Resources/Public/Icons/tx_participants_domain_model_event_type.gif'
    ],
    'types' => [
        '1' => [
            'showitem' => ' title, public, description, color, duration_new, duration, usergroups,'
                . '--div--;LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.tabAdjustEvents, transform_duration, transform_hold, transform_hold_until, transform_inherit'
        ]
    ],
    'columns' => [
        'title' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.title',
            'config' => [
                'type' => 'input',
                'required' => true,
                'max' => 255
            ]
        ],
        'description' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.description',
            'config' => [
                'type' => 'input',
                'max' => 255
            ],
        ],
        'color' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.color',
            'config' => [
                'type' => 'color',
                'default' => '#BBBBBB',
                'nullable' => true,
            ],
        ],
        'public' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.public',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => 1,
            ],
        ],
        // editable for new event types and while no event uses the type (see EventTypeDurationHook)
        'duration_new' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.duration',
            'description' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.duration.description',
            'displayCond' => 'USER:' . \Cylancer\Participants\Domain\TCA\EventTypeTca::class . '->isDurationEditable',
            'config' => [
                'type' => 'number',
                'default' => 180,
                'range' => ['lower' => 1, 'upper' => 40320],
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
            ],
        ],
        // the real value: read only, changed only by the hook (field above or tab "Adjust events")
        'duration' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.duration',
            'description' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.duration.description',
            'displayCond' => 'USER:' . \Cylancer\Participants\Domain\TCA\EventTypeTca::class . '->isDurationLocked',
            'config' => [
                'type' => 'number',
                'default' => 0,
                'readOnly' => true,
            ],
        ],
        'transform_duration' => [
            'exclude' => true,
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.transformDuration',
            'description' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.transformDuration.description',
            'displayCond' => 'REC:NEW:false',
            'config' => [
                'type' => 'number',
                'default' => 0,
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
            ],
        ],
        'transform_hold' => [
            'exclude' => true,
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.transformHold',
            'description' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.transformHold.description',
            'displayCond' => 'REC:NEW:false',
            'onChange' => 'reload',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => 0,
            ],
        ],
        'transform_hold_until' => [
            'exclude' => true,
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.transformHoldUntil',
            'description' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.transformHoldUntil.description',
            'displayCond' => [
                'AND' => ['REC:NEW:false', 'FIELD:transform_hold:REQ:true'],
            ],
            'config' => [
                'type' => 'datetime',
                'format' => 'date',
                'dbType' => 'date',
                'nullable' => true,
            ],
        ],
        'transform_inherit' => [
            'exclude' => true,
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.transformInherit',
            'description' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.transformInherit.description',
            'displayCond' => 'REC:NEW:false',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => 0,
            ],
        ],
        'usergroups' => [
            'label' => 'LLL:EXT:participants/Resources/Private/Language/locallang_db.xlf:tx_participants_domain_model_event_type.usergroups',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'fe_groups',
                'MM' => 'tx_participants_eventtype_usergroup_mm',
            ],
        ],
    ]
];
