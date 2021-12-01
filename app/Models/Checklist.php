<?php

namespace App\Models;

use App\ModelFilters\ChecklistFilter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use EloquentFilter\Filterable;

class Checklist extends Model
{
    use HasFactory;
    use Filterable;

    protected $fillable = [
        'code',
        'description'
    ];

    public function modelFilter()
    {
        return $this->provideFilter(ChecklistFilter::class);
    }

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

    public function chartOfAccounts()
    {
        return $this->belongsToMany(ChartOfAccount::class)
            ->withPivot('user_id')
            ->withTimestamps();
    }
}
