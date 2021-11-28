<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Checklist extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'description'
    ];

    public function tasks()
    {
        return $this->belongsToMany(Task::class)->withTimestamps();
    }

    // Todo: is this still in use?
    public function cards()
    {
        return $this->belongsToMany(Card::class)->withTimestamps();
    }

    public function users()
    {
        return $this->belongsToMany(User::class)
                    ->using(ChecklistUser::class)
                    ->withTimestamps();
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
