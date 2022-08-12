<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScbaaSupplemental extends Model
{
    use HasFactory;

    protected $fillable = [
        'scbaa_root_id',
        'name',
        'year'
    ];

    protected function scbaaSupplementalAmounts()
    {
        return $this->hasMany(ScbaaSupplementalAmount::class);
    }
}
