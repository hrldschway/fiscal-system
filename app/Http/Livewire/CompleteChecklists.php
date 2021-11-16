<?php

namespace App\Http\Livewire;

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

    public function mount()
    {
		$tempChecklists = [];
		foreach($this->checklists as $checklist) {
			array_push($tempChecklists, $checklist->id);
		}

		$this->completedChecklists = $this->card->completedChecklist($tempChecklists, $this->task)->pluck('id', 'id')->toArray();
		
        $this->isReviewer = $this->task->users()->wherePivot('user_id', Auth::user()->id)->exists();
    }

    public function updatedCompletedChecklists()
    {
        foreach ($this->completedChecklists as $key => $completedChecklist) {
			$isChecked = CompletedChecklist::where('card_id', $this->card->id)->where('checklist_id', $key)->where('task_id', $this->task->id)->exists();
            if ($completedChecklist === false && $isChecked) {
                CompletedChecklist::where('card_id', $this->card->id)->where('checklist_id', $key)->where('task_id', $this->task->id)->delete();
                // $this->createHistories(['checklist-incomplete'], $this->board, $this->task, $this->card, null, $key);
            } else {
                $completedChecklist = new CompletedChecklist();

                $completedChecklist->card_id = $this->card->id;
				$completedChecklist->checklist_id = $key;
				$completedChecklist->task_id = $this->task->id;
				$completedChecklist->save();
                // $this->createHistories(['checklist-complete'], $this->board, $this->task, $this->card, null, $key);
            }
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
