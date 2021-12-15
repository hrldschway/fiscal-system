<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Board;
use App\Models\Card;
use App\Enums\Department;
use App\Enums\CardState;
use App\Models\AllotmentReleaseOrderItem;
use App\Enums\AroState;
use App\Models\MyNotification;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $budget = Board::where('department', Department::BUDGET)->first();
        $accounting = Board::where('department', Department::ACCOUNTING)->first();
        $treasury = Board::where('department', Department::TREASURY)->first();
        // $mayorsOffice = Board::where('department', Department::MAYORS_OFFICE)->first();

        $cardsInProgressCount = Card::where('state', CardState::INPROGRESS)->count();
        $cardsSuspendedCount = Card::where('state', CardState::SUSPENDED)->count();
        $cardsApprovedCount = Card::where('state', CardState::APPROVED)->count();

        $inProgressTotalAmount = Card::where('state', CardState::INPROGRESS)->sum('amount');
        $suspendedTotalAmount = Card::where('state', CardState::SUSPENDED)->sum('amount');
        $approvedTotalAmount = Card::where('state', CardState::APPROVED)->sum('amount');

        $totalAllotmentReleaseOrderItemUnapproved = AllotmentReleaseOrderItem::where('state', AroState::FOR_APPROVAL())->count();

        $myNotifications = MyNotification::where('user_id', auth()->user()->id)->where('type', 'cancelled')->orderByDesc('id')->get();

        return view('dashboard/index', compact(
            'budget',
            'accounting',
            'treasury',
            'cardsInProgressCount',
            'cardsSuspendedCount',
            'cardsApprovedCount',
            'inProgressTotalAmount',
            'suspendedTotalAmount',
            'approvedTotalAmount',
            'totalAllotmentReleaseOrderItemUnapproved',
            'myNotifications'
        ));
    }
}
