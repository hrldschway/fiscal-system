<?php

namespace App\Models;

use App\Enums\Gender;
use App\Enums\JobState;
use App\Enums\Grade;
use BenSampo\Enum\Traits\CastsEnums;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use CastsEnums, HasFactory;

    protected $fillable = [
        'employee_number',
        'name',
        'email',
        'contact_number',
        'address',
        'gender',
        'job_title',
        'job_description',
        'job_state',
        'grade',
        'responsibility_center_id'
    ];

    protected $enumCasts = [
        'gender' => Gender::class,
        'job_state' => JobState::class,
        'grade' => Grade::class
    ];

    public function responsibilityCenter()
    {
        return $this->belongsTo(ResponsibilityCenter::class);
    }

    /**
     * Get all of the obligation request for the employee.
     * 
     * @return object|null
     */
    public function obligationRequests()
    {
        return $this->morphMany(ObligationRequest::class, 'payable');
    }

    public function cards()
    {
        return $this->morphToMany(Card::class, 'payeeable');
    }
}
