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
        'root_id',
        'name',
        'year',
    ];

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
