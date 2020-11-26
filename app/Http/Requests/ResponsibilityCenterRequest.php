<?php

namespace App\Http\Requests;

use App\Enums\ResponsibilityCenterType;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class ResponsibilityCenterRequest extends FormRequest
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
            'code' => ['required'],
            'title' => ['required'],
            'acronym' => ['required'],
            'type' => [
                'nullable',
                new EnumValue(ResponsibilityCenterType::class)
            ]
        ];
    }
}
