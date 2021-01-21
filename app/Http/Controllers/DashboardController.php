<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Board;
use App\Enums\Department;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $budget = Board::where('department', Department::BUDGET)->first();
        $accounting = Board::where('department', Department::ACCOUNTING)->first();
        $treasury = Board::where('department', Department::TREASURY)->first();
        $mayorsOffice = Board::where('department', Department::MAYORS_OFFICE)->first();

        return view('dashboard/index', compact('budget', 'accounting', 'treasury', 'mayorsOffice'));
    }
}
