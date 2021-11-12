<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AppropriationSourceRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'title' => ['bail', 'required'],
            'description' => ['bail', 'nullable']
        ];
    }
}
