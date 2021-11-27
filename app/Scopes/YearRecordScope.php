<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Cookie;
use App\Services\SelectedYearService;

class YearRecordScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        $selectedYearService = resolve(SelectedYearService::class)->getSelectedyear();
                
        $builder->whereYear($model->getTable() . '.created_at', '=', $selectedYearService);
    }
}
