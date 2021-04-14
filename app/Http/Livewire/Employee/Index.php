<?php

namespace App\Http\Livewire\Employee;

use App\Models\Employee;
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
        $employees = Employee::searchEmployees($this->search)->latest()->paginate(15);

        return view('livewire.employee.index', compact('employees'));
    }
}
