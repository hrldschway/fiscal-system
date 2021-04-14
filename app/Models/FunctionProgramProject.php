<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FunctionProgramProject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function card()
    {
        return $this->hasOne(Card::class);
    }

    public function scopeSearchFunctionProgramProjects($query, $searchQuery = '')
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('name', 'LIKE', '%' . $searchQuery . '%');
        });
    }
}
