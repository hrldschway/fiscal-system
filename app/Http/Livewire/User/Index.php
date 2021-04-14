<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Livewire\Component;

class Index extends Component
{
    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public $search;

    public function render()
    {
        $users = User::searchUsers($this->search)->latest()->paginate(15);

        return view('livewire.user.index', compact('users'));
    }
}
