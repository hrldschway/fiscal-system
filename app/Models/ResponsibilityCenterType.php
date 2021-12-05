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
}
