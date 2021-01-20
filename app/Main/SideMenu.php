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
                    'obligation-request' => [
                        'icon' => '',
                        'route_name' => 'cards.index',
                        'params' => ['state' => 'All'],
                        'title' => 'Obligation Request'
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
            ],
        ];
    }
}
