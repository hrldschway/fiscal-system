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
                        'route_name' => 'budget.board',
                        'params' => [],
                        'title' => 'Budget Board'
                    ],

                    'responsibility-center' => [
                        'icon' => '',
                        'route_name' => 'responsibilityCenters.index',
                        'params' => [],
                        'title' => 'Responsibility Center'
                    ],

                    'obligation-request' => [
                        'icon' => '',
                        'route_name' => 'obligationRequests.index',
                        'params' => [],
                        'title' => 'Obligation Request'
                    ],

                    'obligation-request search' => [
                        'icon' => '',
                        'route_name' => 'obligationRequests.public',
                        'params' => [],
                        'title' => 'Obligation Request Search'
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
                        'route_name' => 'accounting.board',
                        'params' => [],
                        'title' => 'Accounting Board'
                    ],
                    'employee' => [
                        'icon' => '',
                        'route_name' => 'employees.index',
                        'params' => [],
                        'title' => 'Employee'
                    ],

                    'creditor' => [
                        'icon' => '',
                        'route_name' => 'creditor.index',
                        'params' => [],
                        'title' => 'Creditor'
                    ],

                    'disbursementVoucher' => [
                        'icon' => '',
                        'route_name' => 'disbursement_voucher.index',
                        'params' => [],
                        'title' => 'Disbursement Voucher'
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
                        'route_name' => 'treasury.board',
                        'params' => [],
                        'title' => 'Accounting Board'
                    ],
                ],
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
