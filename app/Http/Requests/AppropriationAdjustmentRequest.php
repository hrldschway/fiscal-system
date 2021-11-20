<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AppropriationAdjustmentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'appropriation_source_id' => ['bail', 'required', 'exists:appropriation_sources,id'],
            'date_of_entry' => ['bail', 'required', 'date'],
            'chart_of_account_id' =>  ['bail', 'required', 'exists:chart_of_accounts,id'],
            'responsibility_center_id' =>  ['bail', 'required', 'exists:responsibility_centers,id'],
            'amount' => ['bail', 'required', 'numeric', 'min:0.01'],
            'year' => ['bail', 'required', 'digits:4', 'integer', 'max:'.(date('Y')+1)]
        ];
    }
}
