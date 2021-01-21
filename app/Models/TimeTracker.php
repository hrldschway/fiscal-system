<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeTracker extends Model
{
    use HasFactory;

    const CREATED_AT = 'opening_at';
    const UPDATED_AT = 'closing_at';

    protected $fillable = ['department_id', 'task_id', 'card_id'];

    public function cards()
    {
        return $this->belongsTo(Card::class);
    }

    public function tasks()
    {
        return $this->belongsTo(Task::class);
    }

    public function board()
    {
        return $this->belongsTo(Board::class);
    }
}
