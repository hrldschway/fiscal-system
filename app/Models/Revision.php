<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Revision extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'year'
    ];

    public function scopeSearchRevisions($query, $searchQuery = '')
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('title', 'LIKE', '%' . $searchQuery . '%');
            $query->orWhere('year', 'LIKE', '%' . $searchQuery . '%');
        });
    }

    public function chartOfAccounts() 
    {
        return $this->hasMany(ChartOfAccount::class);
    }
}
