<?php

namespace App\Models;

use App\QueryBuilders\ScbaaQueryBuilder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scbaa extends Model
{
    use HasFactory;

    protected $table = 'scbaa';

    protected $fillable = [
        'parent_id',
        'root_id',
        'depth',
        'path',
        'name',
        'year',
    ];

    public function newEloquentBuilder($query): ScbaaQueryBuilder
    {
        return new ScbaaQueryBuilder($query);
    }

    protected function getPathAttribute()
    {
        return $this->selectPath($this->id)->pluck('path_id')->first();
    }

    public function getChildrenAttribute()
    {
        return $this->selectChildren($this->id, $this->path)->get();
    }

    public function root()
    {
        return $this->belongsTo(Scbaa::class, 'root_id');
    }

    public function branches()
    {
        return $this->hasMany(Scbaa::class, 'root_id', 'id');
    }

    public function scbaaAmount()
    {
        return $this->hasOne(ScbaaAmount::class);
    }

    public function scbaaSupplementalAmounts()
    {
        return $this->hasMany(ScbaaSupplementalAmount::class);
    }
}
