<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scbaa extends Model
{
    use HasFactory;

    protected $table = 'scbaa';

    protected $fillable = [
        'parent_id',
        'name',
        'year',
    ];

    public function parent()
    {
        return $this->belongsTo(Scbaa::class, 'parent_id');
    }

    public function childrens()
    {
        return $this->hasMany(Scbaa::class, 'parent_id', 'id');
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
