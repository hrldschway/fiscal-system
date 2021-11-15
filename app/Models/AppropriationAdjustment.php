<?php

namespace App\Models;

use App\Scopes\YearRecordScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppropriationAdjustment extends Model
{

    use HasFactory;

    protected $fillable = [
        'appropriation_source_id',
        'particulars',
        'date_of_entry',
        'reference',
        'chart_of_account_id',
        'amount'
    ];

    public function scopeSearchAppropriationAdjustments($query, $searchQuery = '')
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('particulars', 'LIKE', '%' . $searchQuery . '%');
            $query->orWhere('date_of_entry', 'LIKE', '%' . $searchQuery . '%');
            $query->orWhere('amount', 'LIKE', '%' . $searchQuery . '%');
        })->orWhereHas('appropriationSource', function ($query) use ($searchQuery) {
            $query->where('title', 'LIKE', '%' . $searchQuery . '%');
        })->orWhereHas('chartOfAccount', function ($query) use ($searchQuery) {
            $query->where('code', 'LIKE', '%' . $searchQuery . '%');
            $query->where('name', 'LIKE', '%' . $searchQuery . '%');
        });
    }

    public function appropriationSource()
    {
        return $this->belongsTo(AppropriationSource::class);
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }
    
    protected static function booted()
    {
        static::addGlobalScope(new YearRecordScope);
    }
}
