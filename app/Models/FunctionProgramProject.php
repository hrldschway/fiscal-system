<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FunctionProgramProject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description'
    ];

    public function card()
    {
        return $this->hasOne(Card::class);
    }

    public function scopeSearchFunctionProgramProjects($query, $searchQuery = '')
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('name', 'LIKE', '%' . $searchQuery . '%');
            $query->orWhere('code', 'LIKE', '%' . $searchQuery . '%');
            $query->orWhere('description', 'LIKE', '%' . $searchQuery . '%');
        });
    }

    public function allotmentReleaseOrders()
    {
        return $this->hasMany(AllotmentReleaseOrder::class);
    }
    
    public function augmentations() 
    {
        return $this->hasMany(Augmentation::class);
    }

    public function fundAccountItems()
    {
        return $this->hasMany(FundAccountItem::class);
    }
}
