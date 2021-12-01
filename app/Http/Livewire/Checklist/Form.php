<?php

namespace App\Http\Livewire\Checklist;

use App\Models\Board;
use App\Models\ChartOfAccount;
use App\Models\Checklist;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;
use Livewire\Component;

class Form extends Component
{
    public Board $board;

    public Task $task;

    public Checklist $checklist;

    public $chartOfAccountId;

    public $selectedChecklist;

    protected function rules()
    {
        return [
            'checklist.code' => ['nullable', 'digits:4', 'unique:checklists,code,' . object_get($this->checklist, 'id', null)],
            'checklist.description' => ['nullable'],
            'chartOfAccountId' => ['required', 'exists:chart_of_accounts,id'],
            'selectedChecklist' => ['nullable', 'exists:checklists,id'],
        ];
    }

    public function updated($attribute)
    {
        $this->validateOnly($attribute);
    }

    public function getChartOfAccount()
    {
        return ChartOfAccount::firstOrNew(['id' => $this->chartOfAccountId]);
    }

    public function updatedSelectedChecklist()
    {
        $this->resetValidation();
    }

    public function save()
    {
        $validatedData = $this->withValidator(function (Validator $validator) {
            $validator->sometimes('checklist.code', 'required', function ($input) {
                return $input->selectedChecklist == null;
            });

            $validator->sometimes('checklist.description', 'required', function ($input) {
                return $input->selectedChecklist == null;
            });
        })->validate();

        // dd($validatedData);

        // $this->validate();

        if ($validatedData['selectedChecklist']) {
            $checklist = Checklist::find($validatedData['selectedChecklist']);
        } else {
            $checklist = Checklist::firstOrNew(
                ['code' => $validatedData['checklist']['code']],
            );
            $checklist->description = $validatedData['checklist']['description'];
            $checklist->save();
        }

        $checklist->chartOfAccounts()->attach($validatedData['chartOfAccountId'], ['user_id' => Auth::user()->id]);
        $checklist->tasks()->attach($this->task->id);

        // dd('wtf');
        if ($this->checklist) {
            session()->flash('status', 'The checklist was updated.');
        } else {
            session()->flash('status', 'The checklist was attached successfully.');
        }

        return redirect()->route('tasks.checklist', [$this->board->id, $this->task->id]);
    }

    public function mount($boardId, $taskId, $checklistId = null)
    {
        $this->board = Board::firstOrNew(['id' => $boardId]);
        $this->task = Task::firstOrNew(['id' => $taskId]);
        $this->checklist = Checklist::firstOrNew(['id' => $checklistId]);
    }

    public function render()
    {
        $chartOfAccount = $this->getChartOfAccount();
        
        return view('livewire.checklist.form', compact('chartOfAccount'));
    }
}
