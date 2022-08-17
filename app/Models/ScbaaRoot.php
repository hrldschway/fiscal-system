<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScbaaRoot extends Model
{
    use HasFactory;

    protected $fillable = [
        'precedent_root_id',
        'name',
        'year'
    ];

    public function precedent()
    {
        return $this->belongsTo(ScbaaRoot::class, 'precedent_root_id');
    }

    public function scbaaSupplementals()
    {
        return $this->hasMany(ScbaaSupplemental::class);
    }
}
