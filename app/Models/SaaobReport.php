<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaaobReport extends Model
{
    use HasFactory;

    protected $appends = [
        'appropriation_balance',
        'allotment_balance',
    ];

    public function getAppropriationBalanceAttribute()
    {
        return $this->appropriation - $this->allotment;
    }

    public function getAllotmentBalanceAttribute()
    {
        return $this->allotment - $this->obligations;
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }
}
