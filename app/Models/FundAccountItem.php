<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FundAccountItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'fund_account_id',
        'function_program_project_id',
        'responsibility_center_id',
    ];

    public function fundAccount()
    {
        return $this->belongsTo(FundAccount::class);
    }

    public function functionProgramProject()
    {
        return $this->belongsTo(FunctionProgramProject::class);
    }

    public function responsibilityCenter()
    {
        return $this->belongsTo(ResponsibilityCenter::class);
    }

    public function scopeSearchFundAccountItems($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            $query->whereHas('functionProgramProject', function ($query) use ($search) {
                $query->where('code', 'LIKE', '%' . $search . '%')
                    ->orWhere('name', 'LIKE', '%' . $search . '%');
            })->orWhereHas('responsibilityCenter', function ($query) use ($search) {
                $query->where('code', 'LIKE', '%' . $search . '%')
                    ->orWhere('title', 'LIKE', '%' . $search . '%');
            });
        });
    }
}
