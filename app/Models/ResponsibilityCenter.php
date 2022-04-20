<?php

namespace App\Models;

use App\Enums\ResponsibilityCenterType;
use App\Models\ResponsibilityCenterType as ModelsResponsibilityCenterType;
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
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('code', 'LIKE', '%' . $searchQuery . '%')
            ->orWhere('title', 'LIKE', '%' . $searchQuery . '%')
            ->orWhere('acronym', 'LIKE', '%' . $searchQuery . '%')
            ->orWhere('description', 'LIKE', '%' . $searchQuery . '%')
            ->orWhereHas('responsibilityCenterType', function ($query) use ($searchQuery) {
                $query->where('name', 'LIKE', '%' . $searchQuery . '%');
            });
        });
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
}
