<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Creditor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'tin',
        'contact_number',
        'representative_name'
    ];

    /**
     * Get all of the obligation request for the creditor.
     * 
     * @return object|null
     */
    public function obligationRequests()
    {
        return $this->morphMany(ObligationRequest::class, 'payable');
    }

    public function cards()
    {
        return $this->morphToMany(Card::class, 'payeeable');
    }
}
