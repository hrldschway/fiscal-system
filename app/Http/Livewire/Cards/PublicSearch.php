<?php

namespace App\Http\Livewire\Cards;

use App\Models\Card;
use App\Models\Creditor;
use App\Models\Employee;
use Livewire\Component;

class PublicSearch extends Component
{
    public $searchQuery;

    protected $updatesQueryString = [
        'search' => ['except' => '']
    ];

    public function mount()
    {
        $this->searchQuery = request()->query('searchQuery', $this->searchQuery);
    }

    public function render()
    {
        return view('livewire.cards.public-search', [
            'cards' => Card::where(function($query) {
                    $query->where('amount', $this->searchQuery)
                        ->orWhere('state', $this->searchQuery)
                        ->orWhereHasMorph('payeeable', 
                        [Creditor::class, Employee::class], function ($query) {
                            $query->where('name', 'LIKE', '%' . $this->searchQuery . '%');
                        });
                })->get()
        ]);
    }
}
