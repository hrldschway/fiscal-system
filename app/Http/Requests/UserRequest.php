<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
            'name' => ['required'],
            'email' => ['required', 'email', 'unique:users,email,' . ($this->isMethod('PUT') ? $this->user->id : null)],
            'password' => ['bail', $this->isMethod('POST') ? 'required' : 'nullable', 'min:6'],
            'gender' => ['required'],
            'active' => ['nullable'],
            'contact_number' => ['required', 'digits_between:11,13']
        ];
    }
}
