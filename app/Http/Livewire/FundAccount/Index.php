<?php

namespace App\Http\Livewire\FundAccount;

use App\Models\FundAccount;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $fundAccounts = FundAccount::when($this->search, function ($query) {
                $query->searchFundAccounts($this->search);
            })->orderByDesc('created_at')
            ->paginate();

        return view('livewire.fund-account.index', compact('fundAccounts'));
    }
}
