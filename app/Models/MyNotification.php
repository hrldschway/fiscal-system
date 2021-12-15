<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MyNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'card_id',
        'message',
        'type'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cancelledBy()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function card()
    {
        return $this->belongsTo(Card::class);
    }
}
