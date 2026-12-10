<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        // Profile Update
        if ($this->action === 'update') {

            return [
                'name' => ['required','string','max:255'],
                'email' => ['required','email',Rule::unique('users', 'email')
                                                    ->ignore($this->user()->id)],
                'contact_no' => ['nullable']
            ];
        }


        // Password Update
        if ($this->action === 'password') {

            return [
                'old_password' => ['required'],
                'new_password' => ['required','min:8'],
                'confirm_password' => ['required','same:new_password']
            ];
        }

        return [];
    }


    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your name.',
            'email.required' => 'Please enter your email.',
            'email.unique' => 'Email is already taken.',
            'old_password.required' => 'Please enter your old password.',
            'new_password.required' => 'Please enter your new password.',
            'new_password.min' => 'Password must be at least 8 characters.',
            'confirm_password.same' => 'Password confirmation does not match.',
        ];
    }
}
