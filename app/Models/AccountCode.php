<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'account_group',
        'major_account_group'
    ];

    public function card()
    {
        return $this->hasOne(Card::class);
    }
}
