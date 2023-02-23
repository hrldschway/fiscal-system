<?php

namespace App\Console\Commands\Cards;

use App\Models\Card;
use App\Models\ChecklistTask;
use App\Models\CompletedChecklist;
use Illuminate\Console\Command;

class GenerateCompletedChecklists extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cards:generate-completed-checklist';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a completed checklists for old cards.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $cards = Card::withoutGlobalScopes()
            ->select('cards.id', 'ct.task_id')
            ->join('card_task as ct', function ($innerJoin) {
                $innerJoin->on('ct.card_id', 'cards.id')
                    ->where('ct.task_id', '>', 1);
            })->orderBy('cards.id')->get();

        $totalCards = $cards->count();
        $bar = $this->output->createProgressBar($totalCards);
        foreach ($cards as $icard) {
            $checklistTasks = ChecklistTask::from('checklist_task as ct')
                ->select('ct.id', 'ct.checklist_id', 'ct.chart_of_account_id', 'ct.task_id')
                ->selectRaw('IF(cc.id IS NOT NULL, true, false) as is_checked ')
                ->leftJoin('completed_checklists as cc', function ($leftJoin) use ($icard) {
                    $leftJoin->on('cc.chart_of_account_id', 'ct.chart_of_account_id')
                        ->whereRaw('cc.checklist_id = ct.checklist_id')
                        ->whereRaw('cc.task_id = ct.task_id')
                        ->where('cc.card_id', $icard->id);
                })
                ->whereIn(
                    'ct.chart_of_account_id',
                    $icard->cardItems()
                        ->select('chart_of_account_id')
                        ->pluck('chart_of_account_id')
                )
                ->whereRaw('ct.task_id <= ' . $icard->task_id)
                ->havingRaw('is_checked = false')
                ->orderBy('ct.task_id')
                ->orderBy('ct.checklist_id')
                ->get();

            foreach ($checklistTasks as $checklistTask) {
                if ($completedChecklist = CompletedChecklist::whereNull('chart_of_account_id')
                    ->where('card_id', $icard->id)->first()
                ) {
                    $completedChecklist->fill([
                        'checklist_id' => $checklistTask->checklist_id,
                        'chart_of_account_id' => $checklistTask->chart_of_account_id,
                        'task_id' => $checklistTask->task_id
                    ]);
                    $completedChecklist->save();
                } else {
                    $completedChecklist = new CompletedChecklist([
                        'card_id' => $icard->id,
                        'checklist_id' => $checklistTask->checklist_id,
                        'chart_of_account_id' => $checklistTask->chart_of_account_id,
                        'task_id' => $checklistTask->task_id,
                        'user_id' => $checklistTask->user_id
                    ]);
                    $completedChecklist->save();
                }
            }
            $bar->advance();
        }
        $bar->finish();
        $this->newLine();
        $this->info('Generated completed checklists for ' . $totalCards . ' cards.');
    }
}
