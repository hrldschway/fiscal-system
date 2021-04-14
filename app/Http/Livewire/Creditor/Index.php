<?php

namespace App\Http\Livewire\Creditor;

use App\Models\Creditor;
use Livewire\Component;

class Index extends Component
{
    protected $paginationTheme = 'tailwind';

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
