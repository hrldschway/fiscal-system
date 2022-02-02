<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AllotmentReleaseOrderItemTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'allotment_release_order_item_id',
        'user_id',
        'source_id',
        'source_type',
        'amount',
        'state'
    ];

    public function allotmentReleaseOrderItem()
    {
        return $this->belongsTo(AllotmentReleaseOrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
