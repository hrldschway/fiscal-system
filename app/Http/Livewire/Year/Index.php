<?php

namespace App\Http\Livewire\Year;

use App\Models\Year;
use Livewire\Component;
use App\Services\SelectedYearService;

class Index extends Component
{
    public function render(Year $year)
    {
        $year = resolve(SelectedYearService::class)->getSelectedyear();
        $years = Year::all();

        return view('livewire.year.index', compact('years', 'year'));
    }
}
