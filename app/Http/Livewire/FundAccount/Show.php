<?php

namespace App\Http\Livewire\FundAccount;

use App\Models\FundAccount;
use Livewire\Component;
use Livewire\WithPagination;

class Show extends Component
{
    use WithPagination;

    public $search;

    public $fundAccountId;
    
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function mount($fundAccountId)
    {
        $this->fundAccountId = $fundAccountId;
    }

    public function render()
    {
        $fundAccount = FundAccount::find($this->fundAccountId);

        $fundAccountItems = $fundAccount->fundAccountItems()
            ->when($this->search, function ($query) {
                $query->searchFundAccountItems($this->search);
            })->paginate();

        return view('livewire.fund-account.show', compact('fundAccount', 'fundAccountItems'));
    }
}
