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

            'responsibility-center' => [
                'icon' => 'inbox',
                'route_name' => 'responsibilityCenters.index',
                'params' => [],
                'title' => 'Responsibility Center'
            ],

            'obligation-request search' => [
                'icon' => 'inbox',
                'route_name' => 'obligationRequests.public',
                'params' => [],
                'title' => 'Obligation Request Search'
            ],

            'task' => [
                'icon' => 'inbox',
                'route_name' => 'tasks.create',
                'params' => [],
                'title' => 'Task'
            ],
            
            'FPP' => [
                'icon' => 'inbox',
                'route_name' => 'functionProgramProjects.index',
                'params' => [],
                'title' => 'FPP'
            ],

            'user' => [
                'icon' => 'user',
                'route_name' => 'users.index',
                'params' => [],
                'title' => 'User'
            ]
        ];
    }
}
