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
        'total_amount'
    ];

    public function payees()
    {
        return $this->morphedByMany(Payee::class, 'payables');
    }

}
