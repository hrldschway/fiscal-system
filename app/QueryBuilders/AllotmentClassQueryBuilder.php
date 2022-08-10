<?php

namespace App\QueryBuilders;

use App\Models\AppropriationSource;
use App\Models\ChartOfAccount;
use Illuminate\Database\Eloquent\Builder;

class AllotmentClassQueryBuilder extends Builder
{
    public function selectAllotmentClasses($searchQuery = null): Builder
    {
        return $this->where(function ($query) use ($searchQuery) {
            $query->where('code', 'LIKE', '%' . $searchQuery . '%');
            $query->orWhere('acronym', 'LIKE', '%' . $searchQuery . '%');
            $query->orWhere('class', 'LIKE', '%' . $searchQuery . '%');
        });
    }
}
