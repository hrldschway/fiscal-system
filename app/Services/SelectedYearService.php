<?php declare(strict_types = 1);

namespace App\Services;

use App\Models\Year;
use Illuminate\Support\Facades\Cookie;

class SelectedYearService
{
    /**
     * @param Year $year
     * @return string
     */
    public function getSelectedYear(): string
    {
        if (!Cookie::has('selected-year')) {
            return date('Y');
        }

        return (string) Cookie::get('selected-year');
    }
}
