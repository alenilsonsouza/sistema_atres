<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'string|min:3|required',
            'email' => 'string|email|required',
            'password' => 'string|min:6|nullable',
            'type' => 'required|in:ADM,RESTRITO,DEV'
        ];
    }
}
