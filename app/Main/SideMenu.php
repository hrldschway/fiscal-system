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
                'route_name' => 'budget.index',
                'params' => [],
                'title' => 'Budget'
            ],
            'accounting' => [
                'icon' => 'inbox',
                'route_name' => 'accounting.index',
                'params' => [],
                'title' => 'Accounting'
            ],
            'treasurer' => [
                'icon' => 'inbox',
                'route_name' => 'treasurer.index',
                'params' => [],
                'title' => 'Treasurer'
            ]
        ];
    }
}
