
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\Training_coursesController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificateController;



Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');



Route::middleware(['auth'])->group(function () {

    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

   
    Route::get('courses', [CoursesController::class, 'index'])->name('courses.index');

 
    Route::get('training_courses', [Training_coursesController::class, 'index'])
        ->name('training_courses.index');

   
    Route::get('details_training_courses/{id}', [Training_coursesController::class, 'details'])
        ->name('training_courses.details');

    
    Route::get('certificate/download/{id}', [CertificateController::class, 'generatePDF'])
        ->name('certificate.download');
});




Route::middleware(['auth', 'role:admin'])->group(function () {

    
    // Courses
    Route::get('create_courses', [CoursesController::class, 'create'])
        ->name('courses.create');

    Route::post('store_courses', [CoursesController::class, 'store'])
        ->name('courses.store');

    Route::get('edit_courses/{id}', [CoursesController::class, 'edit'])
        ->name('courses.edit');

    Route::post('update_courses/{id}', [CoursesController::class, 'update'])
        ->name('courses.update');

    Route::get('destroy_courses/{id}', [CoursesController::class, 'destroy'])
        ->name('courses.destroy');


    
    // Students
    Route::get('students', [StudentController::class, 'index'])
        ->name('students.index');

    Route::get('create_students', [StudentController::class, 'create'])
        ->name('students.create');

    Route::post('store_students', [StudentController::class, 'store'])
        ->name('students.store');

    Route::get('edit_students/{id}', [StudentController::class, 'edit'])
        ->name('students.edit');

    Route::post('update_students/{id}', [StudentController::class, 'update'])
        ->name('students.update');

    Route::get('destroy_students/{id}', [StudentController::class, 'destroy'])
        ->name('students.destroy');


   
    // Training Courses
    Route::get('create_training_courses', [Training_coursesController::class, 'create'])
        ->name('training_courses.create');

    Route::post('store_training_courses', [Training_coursesController::class, 'store'])
        ->name('training_courses.store');

    Route::get('edit_training_courses/{id}', [Training_coursesController::class, 'edit'])
        ->name('training_courses.edit');

    Route::post('update_training_courses/{id}', [Training_coursesController::class, 'update'])
        ->name('training_courses.update');

    Route::get('destroy_training_courses/{id}', [Training_coursesController::class, 'destroy'])
        ->name('training_courses.destroy');



    // Students Inside Courses
    Route::get(
        'AddStudentToTrainingCourses/{id}',
        [Training_coursesController::class, 'AddStudentToTrainingCourses']
    )->name('training_courses.AddStudentToTrainingCourses');

    Route::post(
        'DOAddStudentToTrainingCourses/{id}',
        [Training_coursesController::class, 'DOAddStudentToTrainingCourses']
    )->name('training_courses.DOAddStudentToTrainingCourses');

    Route::get(
        'DeleteStudentFromTrainingCourses/{id}',
        [Training_coursesController::class, 'DeleteStudentFromTrainingCourses']
    )->name('training_courses.DeleteStudentFromTrainingCourses');
});


Route::get('/contact', function () {
    return view('contact');
})->name('contact');



Route::fallback(function () {
    return "الصفحة غير موجودة - Not Found";
});
