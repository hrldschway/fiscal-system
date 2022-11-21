<?php

namespace App\Models;

use App\AttributeAccessors\ChartOfAccountAttributeAccessor;
use App\Enums\CardState;
use App\ModelFilters\ChartOfAccountFilter;
use App\QueryBuilders\ChartOfAccountQueryBuilder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use EloquentFilter\Filterable;

class ChartOfAccount extends Model
{
    use HasFactory;
    use Filterable;
    use ChartOfAccountAttributeAccessor;

    protected $fillable = [
        'allotment_class_id',
        'revision_id',
        'parent_id',
        'code',
        'name'
    ];

    public function newEloquentBuilder($query): ChartOfAccountQueryBuilder
    {
        return new ChartOfAccountQueryBuilder($query);
    }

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

    public function cardItems()
    {
        return $this->hasMany(CardItem::class);
    }

    public function allotmentReleaseOrderItems()
    {
        return $this->hasMany(AllotmentReleaseOrderItem::class);
    }

    public function allotmentClass()
    {
        return $this->belongsTo(AllotmentClass::class);
    }

    public function revision()
    {
        return $this->belongsTo(Revision::class);
    }

    public function checklists()
    {
        return $this->belongsToMany(Checklist::class)->withPivot('user_id')->withTimestamps();
    }

    public function checklistTasks()
    {
        return $this->hasMany(ChecklistTask::class);
    }

    public function saaobReport()
    {
        return $this->hasOne(SaaobReport::class);
    }

    public function scopeSearchChartOfAccounts($query, $search = '')
    {
        return $this->selectChartOfAccounts($search);
    }

    public function scopeWithResponsibilityCenter($query, $responsibilityCenterId, $allotmentClassId = null, $dateRange = [])
    {
        return $this->selectWithResponsibilityCenter($responsibilityCenterId, $allotmentClassId, $dateRange);
    }
}
