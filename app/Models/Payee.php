<?php

namespace App\Models;

use App\Models\ObligationRequest;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payee extends Model
{
    use HasFactory;

    public function obligationRequests()
    {
        return $this->morphedByMany(ObligationRequest::class, 'payable');
    }
}
