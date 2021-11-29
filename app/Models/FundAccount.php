<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FundAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name'
    ];

    public function scopeSearchFundAccounts($query, $search = '')
    {
        return $query->where('code', 'LIKE', '%' . $search . '%')
                ->orWhere('name', 'LIKE', '%' . $search . '%');
    }

    public function fundAccountItems()
    {
        return $this->hasMany(FundAccountItem::class);
    }

    public function allotmentReleaseOrders()
    {
        return $this->hasMany(AllotmentReleaseOrder::class);
    }
}
