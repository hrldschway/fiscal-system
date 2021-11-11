<?php

namespace App\Http\Livewire\Creditor;

use App\Models\Creditor;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public $search;

    public function render()
    {
        $creditors = Creditor::searchCreditors($this->search)->latest()->paginate(15);

        return view('livewire.creditor.index', compact('creditors'));
    }
}
