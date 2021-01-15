<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory;

    protected $fillable = [
        'payeeable_type',
        'payeeable_id',
        'office',
        'address',
        'function_program_project_id',
        'account_code_id',
        'remarks',
        'amount',
        'state'
    ];

    public function employees()
    {
        return $this->morphedByMany(Employee::class, 'payeeable');
    }

    public function creditors()
    {
        return $this->morphedByMany(Creditor::class, 'payeeable');
    }

    public function accountCode()
    {
        return $this->belongsTo(AccountCode::class);
    }

    public function functionProgramProject()
    {
        return $this->belongsTo(FunctionProgramProject::class);
    }
}
