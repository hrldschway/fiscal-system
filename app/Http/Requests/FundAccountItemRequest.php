<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FundAccountItemRequest extends FormRequest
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
            'fund_account_id' => ['required', 'exists:fund_accounts,id'],
            'function_program_project_id' => ['bail', 'required', 'exists:function_program_projects,id'],
            'responsibility_center_id' => ['bail', 'required', 'exists:responsibility_centers,id'],
        ];
    }
}
