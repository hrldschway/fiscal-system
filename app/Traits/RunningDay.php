<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Models\Board;
use App\Models\Card;
use App\Models\Task;
use App\Models\CardBoardRunningDay;
use App\Models\CardTaskRunningDay;

trait RunningDay
{
    public function boardRunningDay(Board $board, Card $card, $action = null){
        switch ($action) {
            case "start":
                $cardBoardRunningDay = new CardBoardRunningDay;
                $cardBoardRunningDay->board_id = $board->id;
                $cardBoardRunningDay->card_id = $card->id;
                $cardBoardRunningDay->starts_at = now();
                $cardBoardRunningDay->save();
                break;
            case "end":
                $cardBoardRunningDay = CardBoardRunningDay::where('board_id', $board->id)->where('card_id', $card->id)->whereNull('ends_at')->first();
                if (!$cardBoardRunningDay) {
                    return false;
                }

                $cardBoardRunningDay->ends_at = now();
                $cardBoardRunningDay->update();
                break;
        }
    }

    public function taskRunningDay(Task $task, Card $card, $action = null){
        switch ($action) {
            case "start":
                $cardTaskRunningDay = CardTaskRunningDay::where('task_id', $task->id)->where('card_id', $card->id)->first();
                if ($cardTaskRunningDay) {
                    return false;
                }

                $cardTaskRunningDay = new CardTaskRunningDay;
                $cardTaskRunningDay->task_id = $task->id;
                $cardTaskRunningDay->card_id = $card->id;
                $cardTaskRunningDay->starts_at = now();
                $cardTaskRunningDay->save();
                break;
            case "end":
                $cardTaskRunningDay = CardTaskRunningDay::where('task_id', $task->id)->where('card_id', $card->id)->whereNull('ends_at')->first();
                if ($cardTaskRunningDay) {
                    return false;
                }

                $cardTaskRunningDay->ends_at = now();
                $cardTaskRunningDay->update();
                break;
        }
    }
}
