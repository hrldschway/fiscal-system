<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AllotmentClassRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'code' => ['bail', 'required', 'unique:allotment_classes' . ($this->method('put') ? ',code,' . $this->code : null)],
            'acronym' => ['bail', 'required'],
            'class' => ['bail', 'required']
        ];
    }
}
