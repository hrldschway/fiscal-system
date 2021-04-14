<?php

namespace App\Http\Livewire\FunctionProgramProject;

use App\Models\FunctionProgramProject;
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
        $functionProgramProjects = FunctionProgramProject::searchFunctionProgramProjects($this->search)
                                    ->latest()->paginate(15);

        return view('livewire.function-program-project.index', compact('functionProgramProjects'));
    }
}
