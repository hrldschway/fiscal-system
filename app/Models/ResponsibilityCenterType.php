<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResponsibilityCenterType extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function responsibilityCenters()
    {
        return $this->hasMany(ResponsibilityCenter::class);
    }

    public function scopeSearchResponsibilityCenterTypes($query, $search = '')
    {
        return $query->where('name', 'LIKE', '%' . $search . '%');
    }

    public function getResponsibilityCentersByFundAccount(?string $fundAccountId)
    {
        $responsibilityCenters = ResponsibilityCenter::select(
            'responsibility_centers.id',
            'responsibility_centers.code',
            'responsibility_centers.title',
            'responsibility_center_types.name as responsibility_center_type',
        )->join('responsibility_center_types', 'responsibility_center_types.id', '=', 'responsibility_centers.responsibility_center_type_id')
            ->when(FundAccount::where('id', $fundAccountId)->exists(), function ($query) use ($fundAccountId) {
                $query->whereIn(
                    'responsibility_centers.id',
                    FundAccountItem::select('responsibility_center_id')->distinct()
                        ->where('fund_account_id', $fundAccountId)->pluck('responsibility_center_id')
                );
            })->where('responsibility_center_type_id', $this->id)->get();
        return $responsibilityCenters;
    }
}
