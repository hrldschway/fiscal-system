<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScbaaAmount extends Model
{
    use HasFactory;

    public function scbaa()
    {
        return $this->belongsTo(Scbaa::class);
    }
}
