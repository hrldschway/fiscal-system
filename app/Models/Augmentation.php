<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Augmentation extends Model
{
    use HasFactory;

    protected $fillable = [
        'source_responsibility_center_id',
        'source_chart_of_account_id',
        'destination_responsibility_center_id',
        'destination_chart_of_account_id',
        'appropriation_source_id',
        'amount',
        'date_entry',
        'reference_number',
    ];

    public function scopeSearchAugmentations($query, $searchQuery = '')
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('particulars', 'LIKE', '%' . $searchQuery . '%');
            $query->orWhere('date_entry', 'LIKE', '%' . $searchQuery . '%');
            $query->orWhere('reference_number', 'LIKE', '%' . $searchQuery . '%');
        })->orWhereHas('responsibilityCenter', function ($query) use ($searchQuery) {
            $query->where('code', 'LIKE', '%' . $searchQuery . '%');
            $query->orWhere('title', 'LIKE', '%' . $searchQuery . '%');
        })->orWhereHas('functionProgramProject', function ($query) use ($searchQuery) {
            $query->where('code', 'LIKE', '%' . $searchQuery . '%');
            $query->orWhere('name', 'LIKE', '%' . $searchQuery . '%');
        })->orWhereHas('chartOfAccount', function ($query) use ($searchQuery) {
            $query->where('code', 'LIKE', '%' . $searchQuery . '%');
            $query->orWhere('name', 'LIKE', '%' . $searchQuery . '%');
        });
    }

    public function sourceResponsibilityCenter()
    {
        return $this->belongsTo(ResponsibilityCenter::class, 'source_responsibility_center_id');
    }

    public function sourceChartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'source_chart_of_account_id');
    }

    public function destinationResponsibilityCenter()
    {
        return $this->belongsTo(ResponsibilityCenter::class, 'destination_responsibility_center_id');
    }

    public function destinationChartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'destination_chart_of_account_id');
    }
}
