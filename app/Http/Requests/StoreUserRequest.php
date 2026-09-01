<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$this->route('user'),
            'phone' => 'nullable|string|min:10|max:15|regex:/^(\+?\d{1,3}[-.\s]?)?\d{9,12}$/',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/',
            ],
            'role_id' => 'required|exists:roles,id',
            'group_id' => 'nullable|exists:groups,id',
            'is_active' => 'boolean',
        ];
    }
}
