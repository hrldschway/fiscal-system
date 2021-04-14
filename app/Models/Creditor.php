<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Creditor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'office',
        'address',
        'tin',
        'contact_number',
        'representative_name'
    ];

    public function cards()
    {
        return $this->morphMany(Card::class, 'payeeable');
    }
}
