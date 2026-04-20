<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Training_coursesController; // تأكدي من اسم الموديل الذي يجلب بيانات الحجز
use Barryvdh\DomPdf\Facade\Pdf;

class CertificateController extends Controller
{
  public function generatePDF($id)
{
    // الربط بين 3 جداول للحصول على اسم الطالب واسم الكورس الحقيقي
    $data = \DB::table('training_courses_enrolments')
            // 1. ربط جدول الطلاب للحصول على اسم الطالب
            ->join('students', 'training_courses_enrolments.StudentID', '=', 'students.id')
            
            // 2. ربط جدول الدورات التدريبية الوسيط
            ->join('training_courses', 'training_courses_enrolments.training_courses_id', '=', 'training_courses.id')
            
            // 3. ربط جدول الكورسات الأساسي للحصول على اسم الكورس (العلاقة من خلال courseID)
            ->join('courses', 'training_courses.courseID', '=', 'courses.id')
            
            ->where('training_courses_enrolments.id', $id)
            ->select('students.name as student_name', 'courses.name as course_name')
            ->first();

    if(!$data) {
        return "Data logic error: Relationship chain is broken. Please check if IDs match.";
    }

    $details = [
        'student_name' => $data->student_name,
        'course_name'  => $data->course_name,
        'date'         => date('d-m-Y'),
    ];

    // استدعاء المكتبة (تأكدي من وجود الشرطة المائلة \ قبل اسم Pdf لضمان العمل)
  // التعديل يبدأ من هنا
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

return $pdf->stream('Certificate.pdf');}
}