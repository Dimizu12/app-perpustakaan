<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'nim' => ['required', 'string', 'max:20', Rule::unique('members', 'nim')->ignore($this->route('member'))],
            'email' => ['required', 'email', 'max:100', Rule::unique('members', 'email')->ignore($this->route('member'))],
            'phone_num' => 'required|string|max:15',
            'address' => 'required|string',
            'status' => 'required|in:active,non-active',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The member name is required.',
            'name.max' => 'The member name may not be greater than 100 characters.',
            'nim.required' => 'The NIM is required.',
            'nim.max' => 'The NIM may not be greater than 20 characters.',
            'nim.unique' => 'The NIM has already been taken.',
            'email.required' => 'The email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'The email address may not be greater than 100 characters.',
            'email.unique' => 'The email address has already been taken.',
            'phone_num.required' => 'The phone number is required.',
            'phone_num.max' => 'The phone number may not be greater than 15 characters.',
            'address.required' => 'The address is required.',
            'status.required' => 'The status is required.',
            'status.in' => 'The selected status is invalid.',
        ];
    }
}
