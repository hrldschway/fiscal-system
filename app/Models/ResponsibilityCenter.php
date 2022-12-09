<?php

namespace App\Models;

use App\Enums\ResponsibilityCenterType;
use App\Models\ResponsibilityCenterType as ModelsResponsibilityCenterType;
use App\QueryBuilders\ResponsibilityCenterQueryBuilder;
use BenSampo\Enum\Traits\CastsEnums;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResponsibilityCenter extends Model
{
    use CastsEnums, HasFactory;

    protected $fillable = [
        'responsibility_center_type_id',
        'code',
        'title',
        'acronym',
        'description',
        'type'
    ];

    protected $enumCasts = [
        'type' => ResponsibilityCenterType::class,
    ];

    public function newEloquentBuilder($query): ResponsibilityCenterQueryBuilder
    {
        return new ResponsibilityCenterQueryBuilder($query);
    }

    protected function getFullTitleAttribute()
    {
        return $this->code . ($this->title ? ' (' . $this->title . ')' : null);
    }

    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    public function cards()
    {
        return $this->hasMany(Card::class);
    }

    public function scopeSearchResponsibilityCenters($query, $searchQuery = '')
    {
        return $this->selectResponsibilityCenters($searchQuery);
    }

    public function allotmentReleaseOrders()
    {
        return $this->hasMany(AllotmentReleaseOrder::class);
    }

    public function augmentations()
    {
        return $this->hasMany(Augmentation::class, 'source_responsibility_center_id');
    }

    public function responsibilityCenterType()
    {
        return $this->belongsTo(ModelsResponsibilityCenterType::class);
    }

    public function fundAccountItems()
    {
        return $this->hasMany(FundAccountItem::class);
    }

    public function appropriationAdjustments()
    {
        return $this->hasMany(AppropriationAdjustment::class);
    }

    public function getAllotmentClassIdsAttribute()
    {
        return $this->selectAllotmentClassIds($this->id)
            ->pluck('allotment_class_id');
    }

    public function getAllotmentClassWithChartOfAccounts($allotmentClassId = null, $dateRange = ['startDate' => null, 'endDate' => null])
    {
        $allotmentClassId = AllotmentClass::where('id', $allotmentClassId)->exists() ? $allotmentClassId : null;

        $dateRange = checkIfValidDate($dateRange['startDate']) && checkIfValidDate($dateRange['endDate'])
            ? ['startDate' => $dateRange['startDate'], 'endDate' => $dateRange['endDate']] : [];

        $allotmentClasses = ChartOfAccount::withResponsibilityCenter(
            $this->id,
            $allotmentClassId,
            $dateRange
        )->get()->groupBy('allotment_class_id');

        return $allotmentClasses;
    }
}
