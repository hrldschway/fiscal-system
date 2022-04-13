<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FundAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'code',
        'name'
    ];

    protected function getFullTitleAttribute()
    {
        return $this->code . ($this->name ? ' (' . $this->name . ')' : null);
    }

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

    public function parent()
    {
        return $this->belongsTo(FundAccount::class, 'parent_id');
    }

    public function childrens()
    {
        return $this->hasMany(FundAccount::class, 'parent_id', 'id');
    }
}
