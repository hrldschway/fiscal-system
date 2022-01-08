<?php

namespace App\Http\Livewire;

use App\Models\ChecklistTask;
use App\Traits\Historable;
use App\Models\History;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Models\CompletedChecklist;
use Illuminate\Support\Facades\Log;

class CompleteChecklists extends Component
{
    use Historable;

    public $board;

    public $task;

    public $card;

    public $checklists = [];

    public $completedChecklists = ['1'];

    public $isReviewer = false;

    public $isPublic = false;

    public $hasPreviousChecklists = false;

    public $previousChecklists;

    public function mount()
    {
        $tempChecklists = [];
        foreach ($this->checklists as $checklist) {
            array_push($tempChecklists, $checklist->id);
        }

        if ($this->isPublic) {
            $previousChecklistIds = CompletedChecklist::where('task_id', '!=', $this->task->id)
                ->where('card_id', $this->card->id)
                ->pluck('checklist_id');

            foreach ($previousChecklistIds as $previousChecklistId) {
                array_push($tempChecklists, $previousChecklistId);
            }
        }

        $this->completedChecklists = $this->card->completedChecklist($tempChecklists, $this->task)->pluck('id', 'id')->toArray();
        
        $this->isReviewer = $this->task->users()->wherePivot('user_id', Auth::user()->id)->exists();

        $this->hasPreviousChecklists = CompletedChecklist::where('task_id', '!=', $this->task->id)
            ->where('card_id', $this->card->id)->exists();
        
        if ($this->hasPreviousChecklists) {
            $this->previousChecklists = CompletedChecklist::where('task_id', '!=', $this->task->id)
                ->where('card_id', $this->card->id)
                ->get();
        }
    }

    public function updatedCompletedChecklists($value, $id)
    {
        $isChecked = CompletedChecklist::where('card_id', $this->card->id)->where('checklist_id', $id)->where('task_id', $this->task->id)->exists();
        if ($isChecked) {
            CompletedChecklist::where('card_id', $this->card->id)->where('checklist_id', $id)->where('task_id', $this->task->id)->delete();
            
            // Todo: Create history
            $this->createHistories(['checklist-incomplete'], $this->board, $this->task, $this->card, null, $id);
        } else {
            // Todo: Create history
            $completedChecklist = new CompletedChecklist();

            $completedChecklist->card_id = $this->card->id;
            $completedChecklist->checklist_id = $id;
            $completedChecklist->task_id = $this->task->id;
            $completedChecklist->user_id = Auth::user()->id;
            $completedChecklist->save();
            
            $this->createHistories(['checklist-complete'], $this->board, $this->task, $this->card, null, $id);
        }
    }

    public function render()
    {
        return view('livewire.complete-checklists');
    }
}



// <?php

// namespace App\Http\Livewire;

// use App\Traits\Historable;
// use App\Models\History;
// use Illuminate\Support\Facades\Auth;
// use Livewire\Component;

// class CompleteChecklists extends Component
// {
//     use Historable;

//     public $board;

//     public $task;

//     public $card;

//     public $checklists = [];

//     public $completedChecklists = [];

//     public $isReviewer = false;

//     public function mount()
//     {
//         $this->completedChecklists = $this->card->checklists()->pluck('id', 'id')->toArray();

//         $this->isReviewer = $this->task->users()->wherePivot('user_id', Auth::user()->id)->exists();
//     }

//     public function updatedCompletedChecklists()
//     {
//         foreach ($this->completedChecklists as $key => $completedChecklist) {
//             if ($completedChecklist === false && $this->card->checklists()->where('checklist_id', $key)->exists()) {
//                 $this->card->checklists()->detach([$key]);

//                 $this->createHistories(['checklist-incomplete'], $this->board, $this->task, $this->card, null, $key);
//             } elseif ($this->card->checklists()->where('checklist_id', $completedChecklist)->doesntExist()) {
//                 $this->card->checklists()->attach([$key]);
                
//                 $this->createHistories(['checklist-complete'], $this->board, $this->task, $this->card, null, $key);
//             }
//         }
//     }

//     public function render()
//     {
//         return view('livewire.complete-checklists');
//     }
// }
