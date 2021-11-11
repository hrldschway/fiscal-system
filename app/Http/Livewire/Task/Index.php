<?php

namespace App\Http\Livewire\Task;

use App\Models\Board;
use App\Models\Task;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public $search;

    public $board = 'All';

    public function render()
    {
        $boards = Board::whereHas('tasks')->get();

        $tasks = Task::searchTasks($this->search)
                ->when($this->board != 'All', function($query) {
                    $query->where('board_id', $this->board);
                })->latest()->paginate(15);

        return view('livewire.task.index', compact('tasks', 'boards'));
    }
}