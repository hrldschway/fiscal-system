<?php

declare(strict_types = 1);

namespace App\Charts;

use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use App\Models\Board;
use App\Models\Card;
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
        $inProgressCount = Card::where('state', CardState::INPROGRESS)->count();
        $suspendedCount = Card::where('state', CardState::SUSPENDED)->count();
        
        return Chartisan::build()
            ->labels(['In-Progress', 'Suspended'])
            ->dataset('Sample', [$inProgressCount, $suspendedCount]);
    }
}