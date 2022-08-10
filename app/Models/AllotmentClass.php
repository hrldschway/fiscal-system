<?php

namespace App\Models;

use App\AttributeAccessors\AllotmentClassAttributeAccessor;
use App\QueryBuilders\AllotmentClassQueryBuilder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AllotmentClass extends Model
{
    use HasFactory;
    use AllotmentClassAttributeAccessor;

    protected $fillable = [
        'code',
        'acronym',
        'class'
    ];

    public function newEloquentBuilder($query): AllotmentClassQueryBuilder
    {
        return new AllotmentClassQueryBuilder($query);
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
