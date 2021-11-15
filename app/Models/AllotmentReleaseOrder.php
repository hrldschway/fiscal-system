<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AllotmentReleaseOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'fund_code_id',
        'function_program_project_id',
        'responsibility_center_id',
        'appropriation_source_type',
        'date_of_issue',
        'purpose',
        'notes'
    ];

    public function functionProgramProject()
    {
        return $this->belongsTo(FunctionProgramProject::class);
    }

    public function responsibilityCenter()
    {
        return $this->belongsTo(ResponsibilityCenter::class);
    }

    public function allotmentReleaseOrderItems()
    {
        return $this->hasMany(AllotmentReleaseOrderItem::class);
    }
}
