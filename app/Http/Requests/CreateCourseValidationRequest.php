<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateCourseValidationRequest extends FormRequest
{
    
    public function authorize(): bool
    {
        return true;
    }

  
    public function rules(): array
    {
        return [
            'name' => 'required', 'regex:/^[^A-Za-z0-9\u0600-\u06FF\s+#.-]+$/u',
            'active' => 'required'
        ];
    }
    public function messages()
    {
        return [
            'name.required' => 'Name field is required',
            'active.required' => 'Active field is required',
            

        ];
    }
}
