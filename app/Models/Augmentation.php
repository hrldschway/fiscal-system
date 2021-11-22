<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Augmentation extends Model
{
    use HasFactory;

    protected $fillable = [
        'responsibility_center_id',
        'function_program_project_id',
        'chart_of_account_id',
        'particulars',
        'date_entry',
        'reference_number'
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

    public function responsibilityCenter()
    {
        return $this->belongsTo(ResponsibilityCenter::class);
    }

    public function functionProgramProject()
    {
        return $this->belongsTo(FunctionProgramProject::class);
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }
    
    public function appropriationAdjustmentTransactions()
    {
        return $this->hasMany(AppropriationAdjustmentTransaction::class);
    }
}
