<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AugmentationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'responsibility_center_id' => ['bail', 'required', 'exists:responsibility_centers,id'],
            'function_program_project_id' => ['bail', 'required', 'exists:function_program_projects,id'],
            'chart_of_account_id' => ['bail', 'required', 'exists:chart_of_accounts,id'],
            'particulars' => ['bail', 'required'],
            'date_entry' => ['bail', 'required'],
            'reference_number' => ['bail', 'required']
        ];
    }
}
