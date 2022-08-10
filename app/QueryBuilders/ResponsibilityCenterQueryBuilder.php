<?php

namespace App\QueryBuilders;

use App\Models\AllotmentClass;
use App\Models\ChartOfAccount;
use Illuminate\Database\Eloquent\Builder;

class ResponsibilityCenterQueryBuilder extends Builder
{
    public function selectResponsibilityCenters($searchQuery = ''): Builder
    {
        return $this->where(function ($query) use ($searchQuery) {
            $query->where('code', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('title', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('acronym', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('description', 'LIKE', '%' . $searchQuery . '%')
                ->orWhereHas('responsibilityCenterType', function ($query) use ($searchQuery) {
                    $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                });
        });
    }

    public function selectAllotmentClassIds(int $responsibilityCenterId): Builder
    {
        return ChartOfAccount::select('allotment_class_id')->distinct('allotment_class_id')
            ->withResponsibilityCenter($responsibilityCenterId);
    }
}
