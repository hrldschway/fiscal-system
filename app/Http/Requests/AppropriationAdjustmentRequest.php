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
            'particulars' => ['bail', 'required'],
            'date_of_entry' => ['bail', 'required', 'date'],
            'reference' => ['bail', 'nullable'],
            'chart_of_account_id' =>  ['bail', 'required', 'exists:chart_of_accounts,id'],
            'object_of_expenditures' => ['bail', 'required'],
            'amount' => ['bail', 'required', 'numeric', 'min:0.01']
        ];
    }
}
