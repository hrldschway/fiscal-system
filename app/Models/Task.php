<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory;

    use SoftDeletes;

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
        return $this->belongsToMany(Card::class)->wherePivot('is_completed', 0)->withTimestamps();
    }
    
    public function checklists()
    {
        return $this->belongsToMany(Checklist::class)->withTimestamps();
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

    public function scopeSearchTasks($query, $searchQuery = '')
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('name', 'LIKE', '%' . $searchQuery . '%');
        });
    }

    public function checklistTasks()
    {
        return $this->hasMany(ChecklistTask::class);
    }
}
