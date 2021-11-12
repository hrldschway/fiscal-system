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
}
