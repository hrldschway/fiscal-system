<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompletedChecklist extends Model
{
    use HasFactory;

    protected $fillable = [
        'card_id',
        'chart_of_account_id',
        'checklist_id',
        'task_id',
        'user_id'
    ];

    public function card()
    {
        return $this->belongsTo(Card::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function checklist()
    {
        return $this->belongsTo(Checklist::class);
    }
}
