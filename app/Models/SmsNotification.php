<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmsNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'reciever_id',
        'reciever_type',
        'send_at'
    ];

    protected $dates = [
        'send_at',
        'sent_at',
        'canceled_at',
    ];

    public function reciever()
    {
        return $this->morphTo('reciever');
    }

    public function card()
    {
        return $this->morphTo('card');
    }

    public function content()
    {
        return $this->morphTo('content');
    }
}
