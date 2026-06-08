<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Training_coursesController;
use Barryvdh\DomPdf\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use App\Models\Students;
use Illuminate\Support\Facades\DB;

class CertificateController extends Controller
{
    public function generatePDF($id)
    {

        $data = \DB::table('training_courses_enrolments')

            ->join('students', 'training_courses_enrolments.StudentID', '=', 'students.id')


            ->join('training_courses', 'training_courses_enrolments.training_courses_id', '=', 'training_courses.id')

            ->join('courses', 'training_courses.courseID', '=', 'courses.id')

            ->where('training_courses_enrolments.id', $id)
            ->select('students.name as student_name', 'courses.name as course_name')
            ->first();

        if (!$data) {
            return "Data logic error: Relationship chain is broken. Please check if IDs match.";
        }

        $details = [
            'student_name' => $data->student_name,
            'course_name'  => $data->course_name,
            'date'         => date('d-m-Y'),
        ];


        $pdf = \Pdf::loadView('certificates.template', $details)
            ->setPaper('a4', 'landscape')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'margin-top'    => 0,
                'margin-right'  => 0,
                'margin-bottom' => 0,
                'margin-left'   => 0,
            ]);

        return $pdf->stream('Certificate.pdf');
    }
}
