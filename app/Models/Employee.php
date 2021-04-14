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
        'office',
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

    public function cards()
    {
        return $this->morphMany(Card::class, 'payeeable');
    }

       public function scopeSearchEmployees($query, $searchQuery = '')
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('name', 'LIKE', '%' . $searchQuery . '%')
            ->orWhere('employee_number', 'LIKE', '%' . $searchQuery . '%')
            ->orWhere('office', 'LIKE', '%' . $searchQuery . '%');
        });
    }
}
