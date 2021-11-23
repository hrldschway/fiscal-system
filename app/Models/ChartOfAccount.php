<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChartOfAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'allotment_class_id',
        'revision_id',
        'parent_id',
        'code',
        'name'
    ];

    public function parent()
    {
        return $this->belongsTo(ChartOfAccount::class, 'parent_id');
    }

    public function childrens()
    {
        return $this->hasMany(ChartOfAccount::class, 'parent_id', 'id');
    }

    public function scopeSearchChartOfAccounts($query, $search = '')
    {
        return $query->where('name', 'LIKE', '%' . $search . '%')
                    ->OrWhere('code', 'LIKE', '%' . $search . '%')
                    ->orWhereHas('allotmentClass', function ($query) use ($search) {
                        $query->where('code', 'LIKE', '%' . $search . '%');
                        $query->orWhere('acronym', 'LIKE', '%' . $search . '%');
                        $query->orWhere('class', 'LIKE', '%' . $search . '%');
                    })->orWhereHas('revision', function ($query) use ($search) {
                        $query->where('title', 'LIKE', '%' . $search . '%');
                        $query->orWhere('year', 'LIKE', '%' . $search . '%');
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

    public function getTotalAppropriationAdjustmentAmountAttribute()
    {
        return $this->appropriationAdjustments()->sum('amount');
    }
    
    public function card() 
    {
        return $this->hasOne(Card::class);
    }

    public function allotmentReleaseOrderItems()
    {
        return $this->hasMany(AllotmentReleaseOrderItem::class);
    }

    public function getPriorReleaseAttribute()
    {
        return $this->allotmentReleaseOrderItems()->sum('present_release');
    }

    public function allotmentClass()
    {
        return $this->belongsTo(AllotmentClass::class);
    }

    public function revision()
    {
        return $this->belongsTo(Revision::class);
    }
}
