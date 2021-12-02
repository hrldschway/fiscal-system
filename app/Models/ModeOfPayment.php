<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModeOfPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'card_id',
        'employee_id',
        'amount',
        'payment_at',
        'bank_name',
        'bank_number',
        'batch_number'
    ];

    public function card()
    {
        return $this->belongsTo(Card::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
