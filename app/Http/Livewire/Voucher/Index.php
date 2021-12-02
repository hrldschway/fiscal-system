<?php

namespace App\Http\Livewire\Voucher;

use App\Models\Voucher;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public $search;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $vouchers = Voucher::searchVouchers($this->search)->latest()->paginate();

        return view('livewire.voucher.index', compact('vouchers'));
    }
}
