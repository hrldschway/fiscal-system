<?php

namespace App\Http\Livewire\Year;

use App\Models\Year;
use Livewire\Component;

class Index extends Component
{
    public $selectedYear = 2022;

    public function selectYear() 
    {
        dd('asd');
    }

    public function render(Year $year)
    {
        $years = Year::orderByDesc('id')->where('title', $this->selectedYear)->get();

        return view('livewire.year.index', compact('years', 'year'));
    }
}
