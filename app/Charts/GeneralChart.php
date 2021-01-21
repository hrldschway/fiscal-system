<?php

declare(strict_types = 1);

namespace App\Charts;

use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use App\Models\Board;
use App\Enums\Department;
use App\Enums\CardState;

class GeneralChart extends BaseChart
{
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        //Todo: count statistic via realtionsip?
        $budget = Board::where('department', Department::BUDGET)->first();
        $accounting = Board::where('department', Department::ACCOUNTING)->first();
        $treasury = Board::where('department', Department::TREASURY)->first();
        $mayorsOffice = Board::where('department', Department::MAYORS_OFFICE)->first();

        $budgetStatistic = [
            "inprogress" => 0,
            "suspended" => 0,
        ];

        $accountingStatistic = [
            "inprogress" => 0,
            "suspended" => 0,
        ];

        $treasuryStatistic = [
            "inprogress" => 0,
            "suspended" => 0,
        ];

        $mayorsOfficeStatistic = [
            "inprogress" => 0,
            "suspended" => 0,
        ];

        foreach ($budget->tasks as $task) {
            $budgetStatistic['inprogress'] += $task->cards->where('state', CardState::INPROGRESS)->count();
            $budgetStatistic['suspended'] += $task->cards->where('state', CardState::SUSPENDED)->count();
        }

        foreach ($accounting->tasks as $task) {
            $accountingStatistic['inprogress'] += $task->cards->where('state', CardState::INPROGRESS)->count();
            $accountingStatistic['suspended'] += $task->cards->where('state', CardState::SUSPENDED)->count();
        }

        foreach ($treasury->tasks as $task) {
            $treasuryStatistic['inprogress'] += $task->cards->where('state', CardState::INPROGRESS)->count();
            $treasuryStatistic['suspended'] += $task->cards->where('state', CardState::SUSPENDED)->count();
        }

        foreach ($mayorsOffice->tasks as $task) {
            $mayorsOfficeStatistic['inprogress'] += $task->cards->where('state', CardState::INPROGRESS)->count();
            $mayorsOfficeStatistic['suspended'] += $task->cards->where('state', CardState::SUSPENDED)->count();
        }

        return Chartisan::build()
            ->labels(['Budget', 'Accounting', "Treasury", "Mayor's Office"])
            ->dataset('In-Progress', [
                $budgetStatistic['inprogress'],
                $accountingStatistic['inprogress'],
                $treasuryStatistic['inprogress'],
                $mayorsOfficeStatistic['inprogress']
            ])
            ->dataset('Suspended', [
                $budgetStatistic['suspended'],
                $accountingStatistic['suspended'],
                $treasuryStatistic['suspended'],
                $mayorsOfficeStatistic['suspended']
            ]);
    }
}