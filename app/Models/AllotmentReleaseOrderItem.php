<?php

namespace App\Models;

use App\Scopes\YearRecordScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AllotmentReleaseOrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'allotment_release_order_id',
        'chart_of_account_id',
        'total_appropriation',
        'reserved',
        'net_program',
        'prior_release',
        'present_release',
        'total_release',
        'balance_appropriation',
        'state',
    ];

    public function allotmentReleaseOrder()
    {
        return $this->belongsTo(AllotmentReleaseOrder::class);
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }

    protected static function booted()
    {
        static::addGlobalScope(new YearRecordScope);
    }

    public function allotmentReleaseOrderItemTransaction()
    {
        return $this->hasOne(AllotmentReleaseOrderItemTransaction::class);
    }

    public function augmentations()
    {
        return $this->belongsToMany(AllotmentReleaseOrderItem::class, 'allotment_release_order_item_augmentation')->withPivot('amount');
    }
}
