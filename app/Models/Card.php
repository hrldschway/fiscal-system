<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory;

    protected $fillable = [
        'office',
        'address',
        'function_program_project_id',
        'account_code_id',
        'remarks',
        'amount',
        'state'
    ];
}
