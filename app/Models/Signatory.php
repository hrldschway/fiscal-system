<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Signatory extends Model
{
    use HasFactory;

    protected $fillable =[
        'board_id',
        'role_id',
        'name',
    ];

    public function board()
    {
        return $this->belongsTo(Board::class);
    }
}
