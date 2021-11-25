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

    public function augmentations()
    {
        return $this->hasMany(Augmentation::class);
    }

    public function appropriationAdjustments()
    {
        return $this->hasMany(AppropriationAdjustment::class);
    }

    public function getResponsibilityCenterTotalAppropriationAmount($responsibilityCenterId)
    {
        return $this->appropriationAdjustments()
            ->where('responsibility_center_id', $responsibilityCenterId)
            ->sum('amount');
    }

    public function getResponsibilityCenterTotalAllotmentAmount($responsibilityCenterId)
    {
        $latestAllotment = $this->allotmentReleaseOrderItems()
            ->whereHas('allotmentReleaseOrder', function ($query) use ($responsibilityCenterId) {
                $query->where('responsibility_center_id', $responsibilityCenterId);
            })->latest()->first();
        return object_get($latestAllotment, 'total_release', 0);
    }

    public function getResponsibilityCenterTotalObligationAmount($responsibilityCenterId)
    {
        return $this->cards()->where('responsibility_center_id', $responsibilityCenterId)->sum('amount');
    }

    public function getResponsibilityCenterBalanceAppropriationAmount($responsibilityCenterId)
    {
        return $this->getResponsibilityCenterTotalAppropriationAmount($responsibilityCenterId)
            - $this->getResponsibilityCenterTotalAllotmentAmount($responsibilityCenterId);
    }

    public function getResponsibilityCenterBalanceAllotmentAmount($responsibilityCenterId)
    {
        return $this->getResponsibilityCenterTotalAllotmentAmount($responsibilityCenterId)
            - $this->getResponsibilityCenterTotalObligationAmount($responsibilityCenterId);
    }

    public function cards()
    {
        return $this->hasMany(Card::class);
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

    public function scopeWithResponsibilityCenter($query, $responsibilityCenterId, $allotmentClassId = null)
    {
        return $query->when($allotmentClassId, function($query) use($allotmentClassId) {
            $query->where('allotment_class_id', $allotmentClassId);
        })->where(function($query) use ($responsibilityCenterId) {
            return $query->whereHas('cards', function ($query) use ($responsibilityCenterId) {
                $query->where('responsibility_center_id', $responsibilityCenterId);
            })->orWhereHas('allotmentReleaseOrderItems', function ($query) use ($responsibilityCenterId) {
                $query->whereHas('allotmentReleaseOrder', function ($query) use ($responsibilityCenterId) {
                    $query->where('responsibility_center_id', $responsibilityCenterId);
                });
            })->orWhereHas('appropriationAdjustments', function ($query) use ($responsibilityCenterId) {
                $query->where('responsibility_center_id', $responsibilityCenterId);
            });
        });
    }
}
