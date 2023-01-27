<?php

namespace App\Http\Controllers;

use App\Enums\CardState;
use App\Enums\Department;
use App\Models\Board;
use App\Models\Card;
use App\Models\Task;
use Illuminate\Http\Request;
use App\Models\ChecklistTask;
use App\Models\Creditor;
use App\Models\Employee;

class BoardController extends Controller
{
    public function index(Request $request)
    {
        $boards = $request->user()->boards;

        $assignedCards = [];
        $progress = [];

        foreach ($boards as $board) {
            $cardsCount = 0;
            $totalChecklists = 0;
            $totalCheckedChecklist = 0;
            foreach ($board->tasks as $task) {
                $cardsCount += $task->cards()->where('state', '<>', 'Canceled')->count();
                $totalChecklists += $task->checklists->count();

                foreach ($task->cards as $card) {
                    $totalCheckedChecklist += $card->cardCompletedChecklists->count();
                }
            }

            $assignedCards[$board->name] = $cardsCount;
            $totalCardsChecklists = $cardsCount * $totalChecklists;
            // Todo: temporary remove progress in boards
            // if ($totalCheckedChecklist > 0 && $totalCardsChecklists > 0) {
            //     $progress[$board->id] = ($totalCheckedChecklist / $totalCardsChecklists) * 100;
            // } else {
            //     $progress[$board->id] = 0;
            // }
        }
        return view('board.index', compact('assignedCards', 'boards', 'progress'));
    }

    public function board(Board $board)
    {
        $totalChecklist = ChecklistTask::count();
        $tasks = Task::select('id', 'board_id', 'name')
            ->where('board_id', $board->id)->get();
        $tasks->each(function ($task) {
            $task['cards'] = $task->cards()->select(
                'cards.id',
                'cards.amount',
                'cards.obligation_number',
                'cards.state',
                'responsibility_centers.title as responsibility_center',
                'vouchers.reference_number as voucher',
            )->selectRaw("IF(employees.id, CONCAT(employees.first_name, ' ', employees.middle_name, 
                ' ', employees.last_name), creditors.name) as payee")
                ->join('responsibility_centers', 'cards.responsibility_center_id', '=', 'responsibility_centers.id')
                ->leftJoin('vouchers', 'cards.voucher_id', '=', 'vouchers.id')
                ->leftJoin('employees', function ($leftJoin) {
                    $leftJoin->on('employees.id', 'cards.payeeable_id')
                        ->where('cards.payeeable_type', Employee::class);
                })->leftJoin('creditors', function ($leftJoin) {
                    $leftJoin->on('creditors.id', 'cards.payeeable_id')
                        ->where('cards.payeeable_type', Creditor::class);
                })->where('state', '!=', CardState::CANCELED)
                ->when($task->board->department == Department::ACCOUNTING, function ($query) {
                    $query->where('accounting_received_date', '!=', null);
                })->when($task->board->department == Department::TREASURY, function ($query) {
                    $query->where('treasury_received_date', '!=', null);
                })->get();
            $task['total_cards'] = $task['cards']->count();
            $task['cards']->each(function ($card) use ($task) {
                $card['running_days'] = $card->cardRunningDaysInTask($task);
                $card['card_items'] = $card->cardItems()->select('chart_of_accounts.name as chart_of_account')
                    ->join('chart_of_accounts', 'card_items.chart_of_account_id', '=', 'chart_of_accounts.id')
                    ->pluck('chart_of_account');
            });
            return $task;
        });
        return view('board.board', compact('tasks', 'board', 'totalChecklist'));
    }

    public function boardUser(Request $request, Board $board)
    {
        foreach ($request->users as $key => $value) {
            if ($value == 1 && $board->users()->where('user_id', $key)->doesntExist()) {
                $board->users()->attach([$key]);
            } elseif ($value == 0) {
                $board->users()->detach([$key]);
            }
        }
    }

    public function completed(Board $board, Card $card)
    {
        return view('board.completed', compact('board', 'card'));
    }
}
