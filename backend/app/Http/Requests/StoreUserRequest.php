<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'full_name' => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'role'      => 'required|exists:roles,id',
        ];
    }

    public function messages()
    {
        return [
            'role.required' => 'Please select a role.',
            'email.unique'  => 'This email is already taken.',
        ];
    }
}