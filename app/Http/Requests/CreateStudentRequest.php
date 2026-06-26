<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateStudentRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'name' => ['required', 'regex:/^[\pL\s]+$/u'],
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'country_id' => 'required',
            'nationalID' => 'required|numeric|unique:students,nationalID',
            'phone' => 'required|numeric',
            'active' => 'required'
        ];
    }
    public function messages()
    {
        return [
            'name.required' => 'Name field is required',
            'name.regex' => 'Student name must contain letters only',
            'email.required' => 'Email field is required',
            'email.email' => 'Invalid email format',
            'email.unique' => 'Email already exists',
            'password.required' => 'Password field is required',
            'password.min' => 'Password must be at least 6 characters',
            'country_id.required' => 'Country field is required',
            'nationalID.required' => 'NationalID field is required',
            'nationalID.numeric' => 'National ID must contain numbers only',
            'phone.required' => 'Phone field is required',
            'phone.numeric' => 'Phone must contain numbers only',
            'active.required' => 'Active field is required',

        ];
    }
}
