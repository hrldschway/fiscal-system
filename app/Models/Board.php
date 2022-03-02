<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Board extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'department'
    ];
    
    public function histories()
    {
        return $this->hasMany(History::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function cards()
    {
        return $this->belongsToMany(Card::class)->withTimestamps();
    }

    public function cardBoardRunningDays()
    {
        return $this->hasMany(CardBoardRunningDay::class);
    }

    // public function signatories()
    // {
    //     return $this->hasMany(Signatory::class);
    // }
}
