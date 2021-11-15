<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AllotmentReleaseOrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'chart_of_account_id',
        'appropriation_adjustment_id',
        'total_appropriation',
        'reserved',
        'net_program',
        'prior_release',
        'present_release',
        'total_release',
        'balance_appropriation',
    ];

    public function allotmentReleaseOrder()
    {
        return $this->belongsTo(AllotmentReleaseOrder::class);
    }
}
