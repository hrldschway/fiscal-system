<?php

namespace App\Models;

use App\Enums\ResponsibilityCenterType;
use BenSampo\Enum\Traits\CastsEnums;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResponsibilityCenter extends Model
{
    use CastsEnums, HasFactory;

    protected $fillable = [
        'code',
        'title',
        'acronym',
        'type'
    ];

    protected $enumCasts = [
        'type' => ResponsibilityCenterType::class,
    ]; 

    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    public function card()
    {
        return $this->hasOne(Card::class);
    }
}
