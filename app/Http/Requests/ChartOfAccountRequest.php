<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChartOfAccountRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'allotment_class_id' => ['bail', 'required', 'exists:allotment_classes,id'],
            'revision_id' => ['bail', 'required', 'exists:revisions,id'],
            'parent_id' => ['bail', 'nullable', 'exists:chart_of_accounts,id'],
            'code' => ['bail', 'required', 'alpha_dash'],
            'name' => ['bail', 'required']
        ];
    }
}
