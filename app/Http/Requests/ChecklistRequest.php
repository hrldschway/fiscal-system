<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChecklistRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'code' => ['required', 'digits:4', 'unique:checklists,code,' . object_get($this->checklist, 'id', null)],
            'description' => ['required']
        ];
    }
}
