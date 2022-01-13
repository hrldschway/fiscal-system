<?php

namespace App\Main;

use App\Enums\Department;

class SideMenu
{
    /**
     * List of side menu items.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public static function menu()
    {
        return [
            'dashboard' => [
                'icon' => 'home',
                'route_name' => 'dashboard',
                'params' => [],
                'title' => 'Dashboard'
            ],

            'boards' => [
                'icon' => 'archive',
                'route_name' => 'boards.index',
                'params' => [],
                'title' => 'Boards'
            ],

            'Budget' => [
                'icon' => 'archive',
                'params' => [],
                'title' => 'Budget',
                'sub_menu' => [
                    'allotment-class' => [
                        'icon' => '',
                        'route_name' => 'allotmentClasses.index',
                        'params' => [],
                        'title' => 'Allotment Class'
                    ],
                    'revision' => [
                        'icon' => '',
                        'route_name' => 'revisions.index',
                        'params' => [],
                        'title' => 'Revision'
                    ],
                    
                    'chart-of-account' => [
                        'icon' => '',
                        'route_name' => 'chartOfAccounts.index',
                        'params' => [],
                        'title' => 'Chart Of Accounts'
                    ],

                    'responsibility-center-type' => [
                        'icon' => '',
                        'route_name' => 'responsibilityCenterTypes.index',
                        'params' => [],
                        'title' => 'Responsibility Center Types'
                    ],

                    'responsibility-center' => [
                        'icon' => '',
                        'route_name' => 'responsibilityCenters.index',
                        'params' => [],
                        'title' => 'Responsibility Center'
                    ],

                    'FPP' => [
                        'icon' => '',
                        'route_name' => 'functionProgramProjects.index',
                        'params' => [],
                        'title' => 'FPP'
                    ],

                    'fund-accounts' => [
                        'icon' => '',
                        'route_name' => 'fundAccounts.index',
                        'params' => [],
                        'title' => 'Fund Account'
                    ],

                    'appropriation-source' => [
                        'icon' => '',
                        'route_name' => 'appropriationSources.index',
                        'params' => [],
                        'title' => 'Appropriation Source'
                    ],

                    'appropriation-adjustment' => [
                        'icon' => '',
                        'route_name' => 'appropriationAdjustments.index',
                        'params' => [],
                        'title' => 'Appropriation Adjustment'
                    ],

                    'augmentation' => [
                        'icon' => 'inbox',
                        'route_name' => 'augmentations.index',
                        'params' => [],
                        'title' => 'Augmentation'
                    ],

                    'allotment-release-order' => [
                        'icon' => '',
                        'route_name' => 'allotmentReleaseOrders.index',
                        'params' => [],
                        'title' => 'Allotment Release Order'
                    ],
                ],
            ],

            'report' => [
                'icon' => 'file-text',
                'params' => [],
                'title' => 'Reports',
                'sub_menu' => [
                    'saaob' => [
                        'icon' => '',
                        'route_name' => 'reports.saaob.index',
                        'params' => [],
                        'title' => 'SAAOB'
                    ],
                    'scbaa' => [
                        'icon' => '',
                        'route_name' => 'reports.scbaa.index',
                        'params' => [],
                        'title' => 'SCBAA'
                    ],
                    'saaob-lump-sum' => [
                        'icon' => '',
                        'route_name' => 'reports.saaob.lumpSumIndex',
                        'params' => [],
                        'title' => 'SAAOB Lump Sum'
                    ],
                    'soar' => [
                        'icon' => '',
                        'route_name' => 'reports.summaryOfAllotmentReleases',
                        'params' => [],
                        'title' => 'Summary of Allotment Releases'
                    ],
                    'augmentation-report' => [
                        'icon' => '',
                        'route_name' => 'reports.augmentationReport',
                        'params' => [],
                        'title' => 'Augmentation Report'
                    ],
                    'appropriation-source-report' => [
                        'icon' => '',
                        'route_name' => 'reports.appropriationSources',
                        'params' => [],
                        'title' => 'Appropriation Source Report'
                    ],
                    'appropriation-adjustment-report' => [
                        'icon' => '',
                        'route_name' => 'reports.appropriationAdjustmentReport',
                        'params' => [],
                        'title' => 'Appropriation Adjustment Report'
                    ],
                    'budget-report' => [
                        'icon' => '',
                        'route_name' => 'cards.reportSummaryTransactions',
                        'params' => [],
                        'title' => 'Summary of Transactions'
                    ],
                    
                    'accounting' => [
                        'icon' => '',
                        'route_name' => 'reports.accounting',
                        'params' => [],
                        'title' => 'Accounting Report'
                    ],
                ],
            ],

            'Accounting' => [
                'icon' => 'archive',
                'params' => [],
                'title' => 'Accounting',
                'sub_menu' => [
                    'voucher' => [
                        'icon' => '',
                        'route_name' => 'vouchers.index',
                        'params' => [],
                        'title' => 'Voucher'
                    ],
                ],
            ],

            'obligation-request' => [
                'icon' => 'credit-card',
                'route_name' => 'cards.index',
                'params' => [],
                'title' => 'Obligation Request'
            ],
            
            'payee' => [
                'icon' => 'users',
                'params' => [],
                'title' => 'Payee',
                'sub_menu' => [
                    'creditor' => [
                        'icon' => 'inbox',
                        'route_name' => 'creditors.index',
                        'params' => [],
                        'title' => 'Creditor',
                    ],
                    'employee' => [
                        'icon' => 'inbox',
                        'route_name' => 'employees.index',
                        'params' => [],
                        'title' => 'Employee',
                    ],
                ],
            ],

            'obligation-request search' => [
                'icon' => 'search',
                'route_name' => 'cards.public',
                'params' => [],
                'title' => 'Obligation Request Search'
            ],
            
            'administrator' => [
                'icon' => 'user-check',
                'params' => [],
                'title' => 'Administrator',
                'sub_menu' => [
                    'task' => [
                        'icon' => '',
                        'route_name' => 'tasks.index',
                        'params' => [],
                        'title' => 'Task'
                    ],
                    'checklist' => [
                        'icon' => '',
                        'route_name' => 'checklists.index',
                        'params' => [],
                        'title' => 'Checklist'
                    ],
                    'user' => [
                        'icon' => '',
                        'route_name' => 'users.index',
                        'params' => [],
                        'title' => 'User'
                    ],
                    'signatory' => [
                        'icon' => '',
                        'route_name' => 'signatories.index',
                        'params' => [],
                        'title' => 'Signatory'
                    ],
                ],
            ],
        ];
    }
}
