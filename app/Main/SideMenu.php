<?php

namespace App\Main;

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
                    'responsibility-center' => [
                        'icon' => '',
                        'route_name' => 'responsibility_center.index',
                        'params' => [],
                        'title' => 'Responsibility Center'
                    ],

                    'obligation-request' => [
                        'icon' => '',
                        'route_name' => 'obligation_request.index',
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
                    'employee' => [
                        'icon' => '',
                        'route_name' => 'employee.index',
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
                'route_name' => 'treasurer.index',
                'params' => [],
                'title' => 'Treasurer'
            ],

            'user' => [
                'icon' => 'user',
                'route_name' => 'users.create',
                'params' => [],
                'title' => 'User'
            ]
        ];
    }
}
