<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class createtraingcourse extends FormRequest
{
   
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'courseID' => 'required',
            'price' => 'required',
            'start_date' => 'required',
            'end_date' => 'required'

        ];
    }
    public function messages()
    {
        return [
            'courseID.required' => 'Course field is required',
            'price.required' => 'Price field is required',
            'start_date.required' => 'start date field is required',
            'end_date.required' => 'end date field is required'


        ];
    }
}
