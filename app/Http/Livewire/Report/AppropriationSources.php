<?php

namespace App\Http\Livewire\Report;

use App\Models\AppropriationSource;
use Illuminate\Support\Facades\Cookie;
use Livewire\Component;
use Livewire\WithPagination;

class AppropriationSources extends Component
{
    use WithPagination;

    public $dateRange;

    public $startDate;

    public $endDate;

    public $selectedYear;

    public function setDateRange()
    {
        $this->dispatchBrowserEvent('set-date-range');
    }

    public function getDateRange()
    {
        $startDate = trim(strtok($this->dateRange, '-'));
        $this->startDate = date('Y-m-d', strtotime($startDate));
        $endDate = trim(substr(strrchr($this->dateRange, "-"), 1));
        $this->endDate = date('Y-m-d', strtotime($endDate));
    }

    protected $queryString = [
        'search' => ['except' => ''],
        'appropriationSource' => ['except' => 'All'],
        'startDate' => ['except' => ''],
        'endDate' => ['except' => ''],
    ];

    public $search;

    public $appropriationSource = 'All';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->selectedYear = getSelectedYear();
        $this->startDate = $this->selectedYear . '-01-01';
        $this->endDate = $this->selectedYear . '-12-31';
    }

    public function render()
    {
        $titles = AppropriationSource::pluck('title');
        $titles->all();

        $appropriationSources = AppropriationSource::searchAppropriationSources($this->search)
            ->when($this->appropriationSource != 'All', function ($query) {
                $query->where('title', $this->appropriationSource);
            })->whereHas('appropriationAdjustments', function($query) {
                $query->whereBetween('date_of_entry', [$this->startDate, $this->endDate]);
            })->latest()->paginate();

        return view('livewire.report.appropriation-sources', compact('appropriationSources', 'titles'));
    }
}
