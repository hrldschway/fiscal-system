<?php

namespace App\Models;

use App\Enums\AppropriateAdjustmentTransactionState;
use App\Scopes\YearRecordScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppropriationAdjustment extends Model
{

    use HasFactory;

    protected $fillable = [
        'appropriation_source_id',
        'date_of_entry',
        'chart_of_account_id',
        'responsibility_center_id',
        'amount', 
        'year',
        'reference'
    ];

    protected $appends = [
        'reference_number',
    ];

    public function scopeSearchAppropriationAdjustments($query, $searchQuery = '')
    {
        return $query->where(function ($query) use ($searchQuery) {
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

    public function responsibilityCenter()
    {
        return $this->belongsTo(ResponsibilityCenter::class);
    }
    
    protected static function booted()
    {
        static::addGlobalScope(new YearRecordScope);
    }

    public function appropriationAdjustmentTransactions()
    {
        return $this->hasMany(AppropriationAdjustmentTransaction::class);
    }

    public function getReferenceNumberAttribute()
    {
        $reference = '';
        $appropriationAdjustmentTransaction = $this->appropriationAdjustmentTransactions()->where('state', AppropriateAdjustmentTransactionState::ADD)
            ->whereHas('augmentation')->latest()->first();

        if ($appropriationAdjustmentTransaction) {
            $reference = $appropriationAdjustmentTransaction->augmentation->reference_number;
        }

        return $reference;
    }
}
