<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
    ];

    public function getDescriptionAttribute($value)
    {
        if(strpos($value, 'task-') !== false) {
            $taskId = $this->extractId($value, strpos($value, 'task-'));
            $task = Task::find($taskId);
            $taskLink = '<a class="px-2 py-1 rounded-full bg-theme-1 text-white mr-1" href="' . route("boards.board", $task->board->id) . '#task-' . $task->id . '">task.</a>';
            $value = str_replace('task-' . $taskId, $taskLink, $value);
        }

        if(strpos($value, 'card-') !== false) {
            $cardId = $this->extractId($value, strpos($value, 'card-'));
            $card = Card::find($cardId);
            $task = $card->tasks()->first();
            $board = $task->board;
            $cardLink = '<a class="px-2 py-1 rounded-full bg-theme-1 text-white mr-1" href="' . route("cards.show", [$board->id, $task->id, $card->id]) . '">obligation request.</a>';
            $value = str_replace('card-' . $cardId, $cardLink, $value);
        }

        if(strpos($value, 'comment-') !== false) {
            $commentId = $this->extractId($value, strpos($value, 'comment-'));
            $comment = Comment::find($commentId);
            $card = $comment->commentable;
            $task = $card->tasks()->first();
            $board = $task->board;
            $commentLink = '<a class="px-2 py-1 rounded-full bg-theme-1 text-white mr-1" href="' . route("cards.show", [$board->id, $task->id, $card->id]) . '#comment-' . $comment->id . '">comment.</a>';
            $value = str_replace('comment-' . $commentId, $commentLink, $value);
        }
        
        if(strpos($value, 'checklist-') !== false) {
            $checklistId = $this->extractId($value, strpos($value, 'checklist-'));
            $checklist = Checklist::find($checklistId);
            // $checklistLink = "<span class='font-medium'>$checklist->name</span> of <span class='font-medium'>" . $checklist->task->name . "</span> of <span class='font-medium'>" . $checklist->task->board->name . "</span>";
			$checklistLink = "<span class='font-medium'>$checklist->name</span> of <span class='font-medium'>TaskName</span> of <span class='font-medium'>BoardName</span>";
            $value = str_replace('checklist-' . $checklistId, $checklistLink, $value);
        }

        return $value;
    }

    public function board()
    {
        return $this->belongsTo(Board::class);
    }

    public function card()
    {
        return $this->belongsTo(Card::class);
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected function extractId($text, $position){
        $words = explode(' ', $text);
        $characters = -1; 
        foreach($words as $word){
            $characters += strlen($word);
            if($characters >= $position) {
                return str_replace('-', '', strrchr($word, '-'));
            }   
        }
    }
}
