<?php

namespace App\Http\Livewire\Report\Accounting;

use App\Enums\AroState;
use App\Enums\Department;
use App\Models\Card;
use Illuminate\Support\Facades\Cookie;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search;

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

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->selectedYear = Cookie::has('selected-year') ? (string) Cookie::get('selected-year') : date('Y');
    }

    public function render()
    {
        $dateRange = $this->startDate && $this->endDate
            ? ['startDate' => $this->startDate, 'endDate' => $this->endDate] : [];

        $cards = Card::whereHas('boards', function ($query) {
                $query->where('department', '!=', Department::BUDGET);
            })->where('accounting_received_date', '!=', null)
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('obligation_number', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('disbursement_voucher_number', 'LIKE', '%' . $this->search . '%')
                        ->orWhereHas('chartOfAccount', function ($query) {
                            $query->whereHas('allotmentReleaseOrderItems', function ($query) {
                                $query->where('state', AroState::APPROVED)
                                    ->whereHas('allotmentReleaseOrder', function ($query) {
                                        $query->whereHas('fundAccount', function ($query) {
                                            $query->where('code', 'LIKE', '%' . $this->search . '%')
                                                ->orWhere('name', 'LIKE', '%' . $this->search . '%');
                                        });
                                    });
                            });
                        });
                });
            })->when(!empty($dateRange) && $dateRange['startDate'] && $dateRange['endDate'], function ($query) use ($dateRange) {
                $query->whereDate('created_at', '>=', $dateRange['startDate'])
                    ->whereDate('created_at', '<=', $dateRange['endDate']);
            })->get();

        return view('livewire.report.accounting.index', compact('cards'));
    }
}
