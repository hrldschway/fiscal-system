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
            $taskLink = '<a class="underline" href="' . route("boards.board", $this->board->id) . '#task-' . $this->task->id . '"> ' . $this->task->name .' </a>';
            $value = str_replace('task-' . $this->task->id, $taskLink, $value);
        }

        if(strpos($value, 'card-') !== false) {
            $cardId = $this->extractId($value, strpos($value, 'card-'));
            $cardLink = '<a class="underline" href="' . route("cards.show", [$this->board->id, $this->task->id, $this->card->id]) . '">card.</a>';
            $value = str_replace('card-' . $cardId, $cardLink, $value);
        }

        if(strpos($value, 'comment-') !== false) {
            $commentId = $this->extractId($value, strpos($value, 'comment-'));
            $comment = Comment::find($commentId);
            $commentLink = '<a class="underline" href="' . route("cards.show", [$this->board->id, $this->task->id, $this->card->id]) . '#comment-' . $comment->id . '">comment.</a>';
            $value = str_replace('comment-' . $commentId, $commentLink, $value);
        }
        
        if(strpos($value, 'checklist-') !== false) {
            $checklistId = $this->extractId($value, strpos($value, 'checklist-'));
            $checklist = Checklist::find($checklistId);
            $checklistLink = "<span class='font-medium'>$checklist->code - $checklist->description</span> of <span class='font-medium'>" . $this->task->name . "</span> of <span class='font-medium'>" . $this->board->name . "</span>";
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
