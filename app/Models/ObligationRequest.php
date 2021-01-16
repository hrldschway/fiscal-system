<?php

namespace App\Models;

use App\Models\Payee;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ObligationRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'office',
        'address',
        'total_amount',
        'payable_id',
        'payable_type',
    ];

    public function payable()
    {
        return $this->morphTo();
    }

}
