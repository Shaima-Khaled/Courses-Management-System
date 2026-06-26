<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DOAddStudentToCourse extends FormRequest
{
   
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'StudentID' => 'required',
            'enrolments_date' => 'required',
            

        ];
    }
    public function messages()
    {
        return [
            'StudentID.required' => 'Student field is required',
            'enrolments_date.required' => 'enrolments date field is required',
            


        ];
    }
}
