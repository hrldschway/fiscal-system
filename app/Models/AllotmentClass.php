<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AllotmentClass extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'acronym',
        'class'
    ];

    protected function getFullTitleAttribute()
    {
        return $this->code . ($this->class ? ' (' . $this->class . ')' : null);
    }

    public function scopeSearchAllotmentClasses($query, $searchQuery = '')
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('code', 'LIKE', '%' . $searchQuery . '%');
            $query->orWhere('acronym', 'LIKE', '%' . $searchQuery . '%');
            $query->orWhere('class', 'LIKE', '%' . $searchQuery . '%');
        });
    }

    public function chartOfAccounts()
    {
        return $this->hasMany(ChartOfAccount::class);
    }

    public function appropriationAdjustments()
    {
        return $this->hasManyThrough(AppropriationAdjustment::class, ChartOfAccount::class);
    }
}
