<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScbaaSupplementalAmount extends Model
{
    use HasFactory;

    protected $fillable = [
        'scbaa_id',
        'scbaa_supplemental_id',
        'type',
        'amount',
    ];

    public function scbaaSupplemental()
    {
        return $this->belongsTo(ScbaaSupplemental::class);
    }

    public function scbaa()
    {
        return $this->belongsTo(Scbaa::class);
    }
}
