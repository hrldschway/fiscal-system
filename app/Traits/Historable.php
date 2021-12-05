<?php

namespace App\Traits;

use App\Enums\CardState;
use App\Models\Board;
use App\Models\Card;
use App\Models\Checklist;
use App\Models\Comment;
use App\Models\History;
use App\Models\Task;

trait Historable {

    public function createHistories($historyTypes = [], Board $board, Task $task, Card $card, $commentId = null, $checklistId = null, $extra = null)
    {
        if($commentId) {
            $comment = Comment::find($commentId);
        }

        if($checklistId) {
            $checklist = Checklist::find($checklistId);
        }

        foreach($historyTypes as $historyType) {
            $history = new History();
            $history->board_id = $board->id;
            $history->card_id = $card->id;
            $history->task_id = $task->id;
            $history->user_id = auth()->user()->id;

            if($historyType == 'card') {
                $history->description = 'Created a new card-' . $card->id;
            } elseif($historyType == 'task') {
                $history->description = 'Moved the obligation request to task-' . $task->id;
            } elseif($historyType == 'comment' && $comment) {
                $history->description = 'Added a comment-'. $comment->id;
            } elseif($historyType == 'suspended-comment' && $comment) {
                $history->description = strtoupper(CardState::SUSPENDED()) . ' the obligation request with comment-' . $comment->id;
            } elseif($historyType == 'checklist-complete' && $checklist) {
                $history->description = 'Marked the checklist-' . $checklist->id . ' as completed.';
            } elseif($historyType == 'checklist-incomplete' && $checklist) {
                $history->description = 'Marked the checklist-' . $checklist->id . ' as incomplete.';
			} elseif($historyType == 'inprogress') {
                $history->description = 'Marked this card as in-progress';
            } elseif($historyType == 'cancel-card') {
                $history->description = 'Canceled the card-' . $card->id;
            }elseif($historyType == 'voucher-attached') {
				$history->description = 'Voucher number ' . $extra . ' added to this card';
			}

            $history->save();
        }
    }

}
