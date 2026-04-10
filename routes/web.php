<?php

use Illuminate\Support\Facades\Route;
use App\Models\Flight;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\Training_courses;
use App\Http\Controllers\Training_coursesController;

// Route::get('/',['HomeController::class','index'])->name('home');
Route::get('/', function () {
   return view('home');
})->name('home');
// Route::get('/shaim/{age}/', function ($age) {
//     return "my age".$age;
// });

Route::get('login', ['usercontroller::class', 'get_login']);


Route::get('flights', ['flightscontroller::class', 'index']);



//start courses
Route::get('courses', [CoursesController::class, 'index'])->name('courses.index');
Route::get('create_courses', [CoursesController::class, 'create'])->name('courses.create');
Route::post('store_courses', [CoursesController::class, 'store'])->name('courses.store');
Route::get('edit_courses/{id}',[CoursesController::class,'edit'])->name('courses.edit');
Route::post('update_courses/{id}',[CoursesController::class,'update'])->name('courses.update');
Route::get('destroy_courses/{id}',[CoursesController::class,'destroy'])->name('courses.destroy');


//start students
Route::get('students', [StudentController::class, 'index'])->name('students.index');
Route::get('create_students', [StudentController::class, 'create'])->name('students.create');
Route::post('store_students', [StudentController::class, 'store'])->name('students.store');
Route::get('edit_students/{id}',[StudentController::class,'edit'])->name('students.edit');
Route::post('update_students/{id}',[StudentController::class,'update'])->name('students.update');
Route::get('destroy_students/{id}',[StudentController::class,'destroy'])->name('students.destroy');


//start training_courses
Route::get('training_courses', [Training_coursesController::class, 'index'])->name('training_courses.index');
Route::get('create_training_courses', [Training_coursesController::class, 'create'])->name('training_courses.create');
Route::post('store_training_courses', [Training_coursesController::class, 'store'])->name('training_courses.store');
Route::get('edit_training_courses/{id}',[Training_coursesController::class,'edit'])->name('training_courses.edit');
Route::post('update_training_courses/{id}',[Training_coursesController::class,'update'])->name('training_courses.update');
Route::get('destroy_training_courses/{id}',[Training_coursesController::class,'destroy'])->name('training_courses.destroy');
Route::get('details_training_courses/{id}',[Training_coursesController::class,'details'])->name('training_courses.details');
Route::get('AddStudentToTrainingCourses/{id}',[Training_coursesController::class,'AddStudentToTrainingCourses'])->name('training_courses.AddStudentToTrainingCourses');
Route::post('DOAddStudentToTrainingCourses/{id}',[Training_coursesController::class,'DOAddStudentToTrainingCourses'])->name('training_courses.DOAddStudentToTrainingCourses');
Route::get('DeleteStudentFromTrainingCourses/{id}',[Training_coursesController::class,'DeleteStudentFromTrainingCourses'])->name('training_courses.DeleteStudentFromTrainingCourses');

Route::fallback(function () {
   return "not found ";
});
