<?php

namespace App\Http\Livewire\Employee;

use App\Models\Employee;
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
        $employees = Employee::searchEmployees($this->search)->latest()->paginate(15);

        return view('livewire.employee.index', compact('employees'));
    }
}
