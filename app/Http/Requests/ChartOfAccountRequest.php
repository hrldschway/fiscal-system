<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChartOfAccountRequest extends FormRequest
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
            'parent_id' => ['bail', 'nullable', 'exists:chart_of_accounts,id'],
            'code' => ['bail', 'required', 'alpha_dash'],
            'name' => ['bail', 'required']
        ];
    }
}
