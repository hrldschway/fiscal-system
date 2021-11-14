<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use BenSampo\Enum\Rules\EnumValue;
use App\Enums\Gender;
use App\Enums\jobState;
use App\Enums\Grade;
class EmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'employee_number' => ['required'],
            'first_name' => ['required'],
            'middle_name' => ['nullable'],
            'last_name' => ['required'],
            'email' => ['email'],
            'contact_number' => ['nullable'],
            'office' => ['nullable'],
            'address' => ['nullable'],
            'gender' => [
                'nullable',
                new EnumValue(Gender::class)
            ],
            'job_title' => ['nullable'],
            'job_description' => ['nullable'],
            'job_state' => [
                'nullable',
                new EnumValue(JobState::class)
            ],
            'grade' => [
                'nullable',
                new EnumValue(Grade::class)
            ],
            'responsibility_center_id' => [
                'nullable',
                'exists:responsibility_centers,id'
            ]
        ];
    }
}
