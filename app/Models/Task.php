<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'board_id',
        'name'
    ];

    public function board()
    {
        return $this->belongsTo(Board::class);
    }
    
    public function cards()
    {
        return $this->belongsToMany(Card::class)->wherePivot('is_completed',0)->withTimestamps();
    }
    
    public function checklists()
    {
        return $this->hasMany(Checklist::class);
    }

    public function histories()
    {
        return $this->hasMany(History::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function cardTaskRunningDays()
    {
        return $this->hasMany(CardTaskRunningDay::class);
    }
}
