<?php

namespace App\Http\Livewire;

use Livewire\Component;

class CompleteChecklists extends Component
{
    public $board; 

    public $task;

    public $card;

    public $selectAll = false;

    public $checklists;

    public $completedChecklists = [];

    public function mount()
    {
        $this->completedChecklists = $this->card->checklists()->pluck('id')->toArray();
    }

    public function attachChecklists()
    {
        foreach ($this->completedChecklists as $completedChecklist) {
            if($this->card->checklists()->where('checklist_id', $completedChecklist)->doesntExist()) {
                $this->card->checklists()->attach([$completedChecklist]);
            } else {
                $this->card->checklists()->detach([$completedChecklist]);
            }
        }
        
        request()->session()->flash('status', 'The checklist/s was marked as completed!');
    }

    public function updatedSelectAll($value) {
        foreach ($this->checklists as $completedChecklist) {
            if($this->card->checklists()->where('checklist_id', $completedChecklist->id)->doesntExist()) {
                $this->card->checklists()->attach([$completedChecklist->id]);
            }
        }
        
        request()->session()->flash('status', 'The checklist/s was marked as completed!');

        return redirect()->route('cards.show', ['board' => $this->board, 'task' => $this->task, 'card' => $this->card]);
    }

    public function updatedCompletedChecklists()
    {
        dd($this->completedChecklists);
    }

    public function render()
    {
        return view('livewire.complete-checklists');
    }
}
