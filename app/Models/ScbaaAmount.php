<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScbaaAmount extends Model
{
    use HasFactory;

    protected $fillable = [
        'scbaa_id',
        'original',
        'final',
        'actual_amount',
        'original_final_difference',
        'final_actual_amount_difference'
    ];

    public function scbaa()
    {
        return $this->belongsTo(Scbaa::class);
    }
}
