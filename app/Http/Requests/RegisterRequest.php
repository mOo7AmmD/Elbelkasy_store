<?php

namespace App\Http\Requests;

class RegisterRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'name'     => 'required|string|between:3,50',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|between:8,50',
            'phone'    => 'nullable|string|digits:11|unique:users,phone',
        ];
    }
}
