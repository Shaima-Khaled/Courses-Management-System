<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'country_id' => 'required',
            'nationalID' => 'required',
            'phone' => 'required',
            'active' => 'required'
        ];
    }
    public function messages()
    {
        return [
            'name.required' => 'Name field is required',
            'email.required' => 'Email field is required',
            'email.email' => 'Invalid email format',
            'email.unique' => 'Email already exists',
            'password.required' => 'Password field is required',
            'password.min' => 'Password must be at least 6 characters',
            'country_id.required' => 'Country field is required',
            'nationalID.required' => 'NationalID field is required',
            'phone.required' => 'Phone field is required',
            'active.required' => 'Active field is required',
        ];
    }
}
