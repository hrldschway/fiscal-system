<?php

namespace App\Http\Livewire\FunctionProgramProject;

use App\Models\FunctionProgramProject;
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
        $functionProgramProjects = FunctionProgramProject::searchFunctionProgramProjects($this->search)
                                    ->latest()->paginate(15);

        return view('livewire.function-program-project.index', compact('functionProgramProjects'));
    }
}
