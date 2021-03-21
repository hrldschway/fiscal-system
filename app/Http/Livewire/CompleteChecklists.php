<?php

namespace App\Http\Livewire;

use App\Traits\Historable;
use App\Models\History;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CompleteChecklists extends Component
{
    use Historable;

    public $board;

    public $task;

    public $card;

    public $checklists = [];

    public $completedChecklists = [];

    public $isReviewer = false;

    public function mount()
    {
        $this->completedChecklists = $this->card->checklists()->pluck('id', 'id')->toArray();

        $this->isReviewer = $this->task->users()->wherePivot('user_id', Auth::user()->id)->exists();
    }

    public function updatedCompletedChecklists()
    {
        foreach ($this->completedChecklists as $key => $completedChecklist) {
            if ($completedChecklist === false && $this->card->checklists()->where('checklist_id', $key)->exists()) {
                $this->card->checklists()->detach([$key]);

                $this->createHistories(['checklist-incomplete'], $this->board, $this->task, $this->card, null, $key);
            } elseif ($this->card->checklists()->where('checklist_id', $completedChecklist)->doesntExist()) {
                $this->card->checklists()->attach([$key]);
                
                $this->createHistories(['checklist-complete'], $this->board, $this->task, $this->card, null, $key);
            }
        }
    }

    public function render()
    {
        return view('livewire.complete-checklists');
    }
}
