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

            'administrator' => [
                'icon' => 'inbox',
                'params' => [],
                'title' => 'Administrator',
                'sub_menu' => [
                    'task' => [
                        'icon' => '',
                        'route_name' => 'tasks.index',
                        'params' => [],
                        'title' => 'Task'
                    ],
                    'FPP' => [
                        'icon' => '',
                        'route_name' => 'functionProgramProjects.index',
                        'params' => [],
                        'title' => 'FPP'
                    ],
                    'chart-of-account' => [
                        'icon' => '',
                        'route_name' => 'chartOfAccounts.index',
                        'params' => [],
                        'title' => 'Chart Of Accounts'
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
                    'allotment-release-order' => [
                        'icon' => '',
                        'route_name' => 'allotmentReleaseOrders.index',
                        'params' => [],
                        'title' => 'Allotment Release Order'
                    ],
                    'responsibility-center-type' => [
                        'icon' => '',
                        'route_name' => 'responsibilityCenterTypes.index',
                        'params' => [],
                        'title' => 'Responsibility Center Types'
                    ],
                    'fund-accounts' => [
                        'icon' => '',
                        'route_name' => 'fundAccounts.index',
                        'params' => [],
                        'title' => 'Fund Account'
                    ],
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
                ],
            ],

            'payee' => [
                'icon' => 'inbox',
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

            'responsibility-center' => [
                'icon' => 'inbox',
                'route_name' => 'responsibilityCenters.index',
                'params' => [],
                'title' => 'Responsibility Center'
            ],
            
            'augmentation' => [
                'icon' => 'inbox',
                'route_name' => 'augmentations.index',
                'params' => [],
                'title' => 'Augmentation'
            ],

            'obligation-request' => [
                'icon' => 'inbox',
                'route_name' => 'cards.index',
                'params' => [],
                'title' => 'Obligation Request'
            ],

            'obligation-request search' => [
                'icon' => 'inbox',
                'route_name' => 'cards.public',
                'params' => [],
                'title' => 'Obligation Request Search'
            ],

            'user' => [
                'icon' => 'user',
                'route_name' => 'users.index',
                'params' => [],
                'title' => 'User'
            ],
        ];
    }
}
