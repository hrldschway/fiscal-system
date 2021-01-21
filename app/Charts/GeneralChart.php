<?php

declare(strict_types = 1);

namespace App\Charts;

use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;

class GeneralChart extends BaseChart
{
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        return Chartisan::build()
            ->labels(['Budget', 'Accounting', "Treasury", "Mayor's Office"])
            ->dataset('In-Progress', [1, 2, 3, 10])
            ->dataset('Suspended', [6, 3, 2, 4])
            ->dataset('Completed', [6, 5, 1, 9]);
    }
}