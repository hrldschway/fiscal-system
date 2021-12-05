<?php

namespace App\ModelFilters;

use EloquentFilter\ModelFilter;

class ChecklistFilter extends ModelFilter
{
    /**
     * Related Models that have ModelFilters as well as the method on the ModelFilter
     * As [relationMethod => [input_key1, input_key2]].
     *
     * @var array
     */
    public $relations = [
        'tasks',
        'chartOfAccounts'
    ];

    public function search($search)
    {
        return $this->where(function ($query) use ($search) {
            $query->whereLike('code', $search)
                ->whereLike('description', $search, 'or');
        });
    }
}
