<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppropriationSource extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description'
    ];

    public function scopeSearchAppropriationSources($query, $searchQuery = '')
    {
        return $query->where(function ($query) use ($searchQuery) {
                $query->where('title', 'LIKE', '%' . $searchQuery . '%');
                $query->orWhere('description', 'LIKE', '%' . $searchQuery . '%');
        });
    }

    public function augmentations()
    {
        return $this->hasMany(Augmentation::class);
    }

    public function appropriationAdjustments() 
    {
        return $this->hasMany(AppropriationAdjustment::class);
    }

    public function getAppropriationAdjustmentAmount($dateRange = [])
    {
        return $this->appropriationAdjustments()
            ->when($dateRange, function($query) use($dateRange) {
                $query->whereBetween('date_of_entry', [$dateRange['startDate'], $dateRange['endDate']]);
            })->sum('amount');
    }
}
