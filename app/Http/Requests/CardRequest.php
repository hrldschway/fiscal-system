<?php

namespace App\Http\Requests;

use App\Enums\CardState;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class CardRequest extends FormRequest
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
            'payeeable' => ['bail', 'required'],
            'office' => ['bail', 'nullable'],
            'address' => ['bail', 'nullable'],
            'responsibility_center_id' => ['bail', 'required', 'exists:responsibility_centers,id'],
            'function_program_project_id' => ['bail', 'required', 'exists:function_program_projects,id'],
            'account_code_id' => ['bail', 'required', 'exists:account_codes,id'],
            'remarks' => ['bail', 'nullable'],
            'amount' => ['bail', 'required', 'numeric'],
            'state' => [
                'bail',
                'required',
                new EnumValue(CardState::class)
            ]
        ];
    }
}
