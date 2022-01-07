<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppropriationAdjustmentTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'appropriation_adjustment_id',
        'augmentation_id',
        'date_of_entry',
        'amount',
        'state',
        'reference',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appropriationAdjustment()
    {
        return $this->belongsTo(AppropriationAdjustment::class);
    }

    public function augmentation()
    {
        return $this->belongsTo(Augmentation::class);
    }
}
