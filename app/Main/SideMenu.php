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
            
            'budget' => [
                'icon' => 'inbox',
                'params' => [],
                'title' => 'Budget',
                'sub_menu' => [

                    'board' => [
                        'icon' => '',
                        'route_name' => 'boards.budget',
                        'params' => [],
                        'title' => 'Budget Board'
                    ],

                    'obligation-request' => [
                        'icon' => '',
                        'route_name' => 'obligationRequests.index',
                        'params' => [],
                        'title' => 'Obligation Request'
                    ],
                ],
            ],

            'accounting' => [
                'icon' => 'inbox',
                'params' => [],
                'title' => 'Accounting',
                'sub_menu' => [
                    'accounting' => [
                        'icon' => '',
                        'route_name' => 'boards.accounting',
                        'params' => [],
                        'title' => 'Accounting Board'
                    ],
                ],
            ],

            'treasurer' => [
                'icon' => 'inbox',
                'params' => [],
                'title' => 'Treasurer',
                'sub_menu' => [
                    'treasurer' => [
                        'icon' => '',
                        'route_name' => 'boards.treasury',
                        'params' => [],
                        'title' => 'Treasury Board'
                    ],
                ],
            ],

            'mayorsOffice' => [
                'icon' => 'inbox',
                'params' => [],
                'title' => "Mayor's Office",
                'sub_menu' => [
                    'mayorsOffice' => [
                        'icon' => '',
                        'route_name' => 'boards.mayorsOffice',
                        'params' => [],
                        'title' => "Mayor's Office"
                    ],
                ],
            ],

            'administrator' => [
                'icon' => 'inbox',
                'params' => [],
                'title' => 'Administrator',
                'sub_menu' => [
                    'board' => [
                        'icon' => '',
                        'params' => [],
                        'title' => 'Board'
                    ],
                    'task' => [
                        'icon' => '',
                        'route_name' => 'tasks.create',
                        'params' => [],
                        'title' => 'Task'
                    ],
                    'FPP' => [
                        'icon' => '',
                        'route_name' => 'functionProgramProjects.index',
                        'params' => [],
                        'title' => 'FPP'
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
                        'route_name' => 'creditor.index',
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

            'checklist' => [
                'icon' => 'inbox',
                'route_name' => 'checklists.create',
                'params' => [],
                'title' => 'Checklist'
            ],
            
            'FPP' => [
                'obligation-request search' => [
                    'icon' => 'inbox',
                    'route_name' => 'obligationRequests.public',
                    'params' => [],
                    'title' => 'Obligation Request Search'
                ],

                'user' => [
                    'icon' => 'user',
                    'route_name' => 'users.index',
                    'params' => [],
                    'title' => 'User'
                ]
            ]
        ];
    }
}