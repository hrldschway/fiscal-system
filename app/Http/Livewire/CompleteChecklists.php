<?php

namespace App\Http\Livewire;

use App\Traits\Historable;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Models\CompletedChecklist;
use Illuminate\Support\Facades\DB;

class CompleteChecklists extends Component
{
    use Historable;

    public $board;

    public $task;

    public $card;

    public $isReviewer = false;

    public $isPublic = false;

    public $previousChecklists;

    protected function getChartOfAccountWithChecklists()
    {
        return DB::table('checklist_task as ct')
            ->select(
                'ct.id',
                'ct.chart_of_account_id',
                'ct.checklist_id',
                'ct.task_id',
                'coa.name',
                'cl.code as code',
                'cl.description as description'
            )
            ->selectRaw('IF(cc.id IS NOT NULL, true, false) as is_checked')
            ->join('chart_of_accounts as coa', 'ct.chart_of_account_id', 'coa.id')
            ->join('checklists as cl', 'cl.id', 'ct.checklist_id')
            ->leftJoin('completed_checklists as cc', function ($leftJoin) {
                $leftJoin->on('cc.chart_of_account_id', 'ct.chart_of_account_id')
                    ->whereRaw('cc.checklist_id = ct.checklist_id')
                    ->where('cc.card_id', $this->card->id)
                    ->where('cc.task_id', $this->task->id);
            })
            ->where('ct.task_id', $this->task->id)
            ->whereIn(
                'ct.chart_of_account_id',
                $this->card->cardItems()
                    ->select('chart_of_account_id')
                    ->pluck('chart_of_account_id')
            )->orderBy('coa.id')
            ->orderBy('ct.checklist_id')
            ->get()->groupBy('name');
    }

    public function updateChecklistCompletion($checklistId, $chartOfAccountId)
    {
        if ($completedChecklist = CompletedChecklist::where('card_id', $this->card->id)
            ->where('checklist_id', $checklistId)
            ->where('chart_of_account_id', $chartOfAccountId)
            ->where('task_id', $this->task->id)->first()
        ) {
            $completedChecklist->delete();
            $this->createHistories(['checklist-incomplete'], $this->board, $this->task, $this->card, null, $checklistId);
        } else {
            $completedChecklist = new CompletedChecklist();
            $completedChecklist->card_id = $this->card->id;
            $completedChecklist->chart_of_account_id = $chartOfAccountId;
            $completedChecklist->checklist_id = $checklistId;
            $completedChecklist->task_id = $this->task->id;
            $completedChecklist->user_id = Auth::user()->id;
            $completedChecklist->save();
            $this->createHistories(['checklist-complete'], $this->board, $this->task, $this->card, null, $checklistId);
        }
    }

    public function mount()
    {
        $this->isReviewer = $this->task->users()->wherePivot('user_id', Auth::user()->id)->exists();
        $this->previousChecklists = CompletedChecklist::where('task_id', '!=', $this->task->id)
            ->where('card_id', $this->card->id)->get();
    }

    public function render()
    {
        $chartOfAccountWithChecklists = $this->getChartOfAccountWithChecklists();
        return view('livewire.complete-checklists', compact('chartOfAccountWithChecklists'));
    }
}
