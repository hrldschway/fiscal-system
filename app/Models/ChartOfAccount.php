<?php

namespace App\Models;

use App\Enums\CardState;
use App\ModelFilters\ChartOfAccountFilter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use EloquentFilter\Filterable;

class ChartOfAccount extends Model
{
    use HasFactory;
    use Filterable;

    protected $fillable = [
        'allotment_class_id',
        'revision_id',
        'parent_id',
        'code',
        'name'
    ];

    public function modelFilter()
    {
        return $this->provideFilter(ChartOfAccountFilter::class);
    }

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

    public function getResponsibilityCenterTotalAppropriationAmount($responsibilityCenterId, $dateRange = [])
    {
        return $this->appropriationAdjustments()->selectRaw('SUM(amount) as amount')
            ->where('responsibility_center_id', $responsibilityCenterId)
            ->when(!empty($dateRange) && $dateRange['startDate'] && $dateRange['endDate'], function ($query) use ($dateRange) {
                $query->whereBetween('date_of_entry', [$dateRange['startDate'], $dateRange['endDate']]);
            })->sum('amount');
    }

    public function getResponsibilityCenterTotalAllotmentAmount($responsibilityCenterId, $dateRange = [])
    {
        return object_get($this->allotmentReleaseOrderItems()->select('total_release')
            ->where('present_release', '>', 0)
            ->whereHas('allotmentReleaseOrder', function ($query) use ($responsibilityCenterId, $dateRange) {
                $query->where('responsibility_center_id', $responsibilityCenterId)
                    ->when(!empty($dateRange) && $dateRange['startDate'] && $dateRange['endDate'], function ($query) use ($dateRange) {
                        $query->whereBetween('date_of_issue', [$dateRange['startDate'], $dateRange['endDate']]);
                    });
            })->latest()->first(), 'total_release', 0);
    }

    public function getResponsibilityCenterTotalObligationAmount($responsibilityCenterId, $dateRange = [])
    {
        return CardItem::selectRaw('SUM(amount) as amount')->where('chart_of_account_id', $this->id)
            ->whereHas('card', function ($query) use ($responsibilityCenterId, $dateRange) {
                $query->where('responsibility_center_id', $responsibilityCenterId)
                    ->whereIn('state', [CardState::INPROGRESS, CardState::APPROVED])
                    ->when(!empty($dateRange) && $dateRange['startDate'] && $dateRange['endDate'], function ($query) use ($dateRange) {
                        $query->whereDate('created_at', '>=', $dateRange['startDate'])
                            ->whereDate('created_at', '<=', $dateRange['endDate']);
                    });
            })->sum('amount');
    }

    public function getResponsibilityCenterBalanceAppropriationAmount($responsibilityCenterId, $dateRange = [])
    {
        return $this->getResponsibilityCenterTotalAppropriationAmount($responsibilityCenterId, $dateRange)
            - $this->getResponsibilityCenterTotalAllotmentAmount($responsibilityCenterId, $dateRange);
    }

    public function getResponsibilityCenterBalanceAllotmentAmount($responsibilityCenterId, $dateRange = [])
    {
        return $this->getResponsibilityCenterTotalAllotmentAmount($responsibilityCenterId, $dateRange)
            - $this->getResponsibilityCenterTotalObligationAmount($responsibilityCenterId, $dateRange);
    }

    public function cardItems()
    {
        return $this->hasMany(CardItem::class);
    }

    public function allotmentReleaseOrderItems()
    {
        return $this->hasMany(AllotmentReleaseOrderItem::class);
    }

    public function getPriorReleaseAttribute()
    {
        return $this->allotmentReleaseOrderItems()
            ->select('SUM(present_release)')->sum('present_release');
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

    public function scopeWithResponsibilityCenter($query, $responsibilityCenterId, $allotmentClassId = null, $dateRange = [])
    {
        return $query->when($allotmentClassId, function ($query) use ($allotmentClassId) {
            $query->where('allotment_class_id', $allotmentClassId);
        })->where(function ($query) use ($responsibilityCenterId, $dateRange) {
            return $query->whereHas('cardItems', function ($query) use ($responsibilityCenterId, $dateRange) {
                $query->whereHas('card', function ($query) use ($responsibilityCenterId, $dateRange) {
                    $query->where('responsibility_center_id', $responsibilityCenterId)
                        ->when(!empty($dateRange) && $dateRange['startDate'] && $dateRange['endDate'], function ($query) use ($dateRange) {
                            $query->whereDate('created_at', '>=', $dateRange['startDate'])
                                ->whereDate('created_at', '<=', $dateRange['endDate']);
                        });
                });
            })->orWhereHas('allotmentReleaseOrderItems', function ($query) use ($responsibilityCenterId, $dateRange) {
                $query->whereHas('allotmentReleaseOrder', function ($query) use ($responsibilityCenterId, $dateRange) {
                    $query->where('responsibility_center_id', $responsibilityCenterId)
                        ->when(!empty($dateRange) && $dateRange['startDate'] && $dateRange['endDate'], function ($query) use ($dateRange) {
                            $query->whereBetween('date_of_issue', [$dateRange['startDate'], $dateRange['endDate']]);
                        });
                });
            })->orWhereHas('appropriationAdjustments', function ($query) use ($responsibilityCenterId, $dateRange) {
                $query->where('responsibility_center_id', $responsibilityCenterId)
                    ->when(!empty($dateRange) && $dateRange['startDate'] && $dateRange['endDate'], function ($query) use ($dateRange) {
                        $query->whereBetween('date_of_entry', [$dateRange['startDate'], $dateRange['endDate']]);
                    });
            });
        });
    }

    public function checklists()
    {
        return $this->belongsToMany(Checklist::class)
            ->withPivot('user_id')
            ->withTimestamps();
    }

    public function checklistTasks()
    {
        return $this->hasMany(ChecklistTask::class);
    }

    public function saaobReport()
    {
        return $this->hasOne(SaaobReport::class);
    }
}
