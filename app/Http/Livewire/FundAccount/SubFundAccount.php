<?php

namespace App\Http\Livewire\FundAccount;

use App\Models\FundAccount;
use Livewire\Component;
use Livewire\WithPagination;

class SubFundAccount extends Component
{
    use WithPagination;

    public $search;
    public $fundAccountId;
    public FundAccount $fundAccount;

    public function getFundAccount()
    {
        $this->fundAccount = FundAccount::find($this->fundAccountId);
    }

    public function getSubFundAccounts()
    {
        $subFundAccounts = $this->fundAccount->childrens();

        if ($this->search) {
            $subFundAccounts->searchFundAccounts($this->search);
        }

        return $subFundAccounts->paginate();
    }

    public function mount($fundAccountId)
    {
        $this->fundAccountId = $fundAccountId;
    }

    public function render()
    {
        $this->getFundAccount();
        $subFundAccounts = $this->getSubFundAccounts();

        return view('livewire.fund-account.sub-fund-account', compact('subFundAccounts'));
    }
}
