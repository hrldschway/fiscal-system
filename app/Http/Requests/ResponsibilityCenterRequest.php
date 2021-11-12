<?php

namespace App\Http\Requests;

use App\Enums\ResponsibilityCenterType;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class ResponsibilityCenterRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'responsibility_center_type_id' => ['bail', 'required', 'exists:responsibility_center_types,id'],
            'code' => ['bail', 'required'],
            'title' => ['bail', 'required'],
            'acronym' => ['bail', 'required'],
            'description' => ['bail', 'required', 'max:255'],
            'type' => [
                'nullable',
                new EnumValue(ResponsibilityCenterType::class)
            ]
        ];
    }
}
