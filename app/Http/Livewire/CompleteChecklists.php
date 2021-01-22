<?php

namespace App\Http\Livewire;

use App\Models\History;
use Livewire\Component;

class CompleteChecklists extends Component
{
    public $board;

    public $task;

    public $card;

    public $checklists = [];

    public $completedChecklists = [];

    public function mount()
    {
        $this->completedChecklists = $this->card->checklists()->pluck('id', 'id')->toArray();
    }

    public function updatedCompletedChecklists()
    {
        foreach ($this->completedChecklists as $key => $completedChecklist) {
            if ($completedChecklist === false && $this->card->checklists()->where('checklist_id', $key)->exists()) {
                $this->card->checklists()->detach([$key]);

                $history = new History();
                $history->board_id = $this->board->id;
                $history->card_id = $this->card->id;
                $history->task_id = $this->task->id;
                $history->user_id = auth()->user()->id;
                $history->description = 'marked the checklist-' . $key . ' as incomplete.';
                $history->save();

                request()->session()->flash('status', 'The checklist was marked as incomplete!');
                return redirect()->route('cards.show', ['board' => $this->board, 'task' => $this->task, 'card' => $this->card]);
            } else {
                if ($this->card->checklists()->where('checklist_id', $completedChecklist)->doesntExist()) {
                    $this->card->checklists()->attach([$key]);
                    
                    $history = new History();
                    $history->board_id = $this->board->id;
                    $history->card_id = $this->card->id;
                    $history->task_id = $this->task->id;
                    $history->user_id = auth()->user()->id;
                    $history->description = 'marked the checklist-' . $key . ' as completed.';
                    $history->save();

                    request()->session()->flash('status', 'The checklist was marked as completed!');
                    return redirect()->route('cards.show', ['board' => $this->board, 'task' => $this->task, 'card' => $this->card]);
                }
            }
        }
    }

    public function render()
    {
        return view('livewire.complete-checklists');
    }
}
