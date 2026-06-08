<?php

namespace App\Http\Controllers;

use App\Http\Requests\createtraingcourse;
use App\Http\Requests\DOAddStudentToCourse;
use App\Models\Courses;
use App\Models\Students;
use App\Models\Training_courses;
use App\Models\Training_courses_enrolments;
use Illuminate\Support\Facades\Auth;

class Training_coursesController extends Controller
{
    public function index()
    {
        $data = Training_courses::all();

        foreach ($data as $info) {
            $info->course_name = Courses::where('id', $info->courseID)->value('name');
        }

        return view('training_courses.index', ['data' => $data]);
    }

    public function create()
    {
        $courses = Courses::select('id', 'name')
            ->where("active", 1)
            ->get();

        return view('training_courses.create', ['Courses' => $courses]);
    }

    public function store(createtraingcourse $request)
    {
        $training = new Training_courses();

        $training->courseID = $request->courseID;
        $training->start_date = $request->start_date;
        $training->end_date = $request->end_date;
        $training->price = $request->price;
        $training->notes = $request->notes;

        $training->save();

        return redirect()->route('training_courses.index')
            ->with(['success' => 'Data added successfully']);
    }

    public function edit(int $id)
    {
        $data = Training_courses::find($id);

        if (!$data) {
            return redirect()->route('training_courses.index')
                ->with(['error' => 'Sorry unable to access the requested data']);
        }

        $courses = Courses::select('id', 'name')
            ->where("active", 1)
            ->get();

        return view('training_courses.edit', [
            'data' => $data,
            'Courses' => $courses
        ]);
    }

    public function update(int $id, createtraingcourse $request)
    {
        $dataTraining = Training_courses::find($id);

        if (!$dataTraining) {
            return redirect()->route('training_courses.index')
                ->with(['error' => 'Sorry unable to access the requested data']);
        }

        $dataTraining->courseID = $request->courseID;
        $dataTraining->start_date = $request->start_date;
        $dataTraining->end_date = $request->end_date;
        $dataTraining->price = $request->price;
        $dataTraining->notes = $request->notes;

        $dataTraining->save();

        return redirect()->route('training_courses.index')
            ->with(['success' => 'Updated successfully']);
    }

    public function destroy(int $id)
    {
        $dataTraining = Training_courses::find($id);

        if (!$dataTraining) {
            return redirect()->route('training_courses.index')
                ->with(['error' => 'Not found']);
        }

        $dataTraining->delete();

        return redirect()->route('training_courses.index')
            ->with(['success' => 'Deleted successfully']);
    }

    public function details(int $id)
    {
        $dataTraining = Training_courses::find($id);

        if (!$dataTraining) {
            return redirect()->route('training_courses.index')
                ->with(['error' => 'Not found']);
        }

        $dataTraining->course_name = Courses::where('id', $dataTraining->courseID)->value('name');

        $dataTraining->StudentCounter = Training_courses_enrolments::where('training_courses_id', $id)->count();

        if (auth::check() && auth::user()->role == 'admin') {

            $training_courses_enrolments = Training_courses_enrolments::where('training_courses_id', $id)->get();

        } else {

            $student = Students::where('user_id', Auth::id())->first();

            if (!$student) {
                $training_courses_enrolments = collect();
            } else {
                $training_courses_enrolments = Training_courses_enrolments::where('training_courses_id', $id)
                    ->where('StudentID', $student->id)
                    ->get();
            }
        }

        foreach ($training_courses_enrolments as $info) {
            $info->student_name = Students::where('id', $info->StudentID)->value('name');
        }

        return view('training_courses.details', [
            'data' => $dataTraining,
            'training_courses_enrolments' => $training_courses_enrolments
        ]);
    }

    public function AddStudentToTrainingCourses(int $id)
    {
        $dataTraining = Training_courses::find($id);

        if (!$dataTraining) {
            return redirect()->route('training_courses.index')
                ->with(['error' => 'Not found']);
        }

        $students = Students::select('id', 'name')
            ->where("active", 1)
            ->get();

        return view('training_courses.AddStudentToTrainingCourses', [
            'Students' => $students,
            'data' => $dataTraining
        ]);
    }

    public function DOAddStudentToTrainingCourses(int $id, DOAddStudentToCourse $request)
    {
        $dataTraining = Training_courses::find($id);

        if (!$dataTraining) {
            return redirect()->route('training_courses.index')
                ->with(['error' => 'Not found']);
        }

        $exists = Training_courses_enrolments::where('training_courses_id', $id)
            ->where('StudentID', $request->StudentID)
            ->exists();

        if ($exists) {
            return redirect()->route('training_courses.details', $id)
                ->with(['error' => 'Student already registered']);
        }

        Training_courses_enrolments::create([
            'training_courses_id' => $id,
            'StudentID' => $request->StudentID,
            'enrolments_date' => $request->enrolments_date
        ]);

        return redirect()->route('training_courses.details', $id)
            ->with(['success' => 'Student added successfully']);
    }

    public function DeleteStudentFromTrainingCourses(int $id)
    {
        $record = Training_courses_enrolments::find($id);

        if (!$record) {
            return redirect()->route('training_courses.index')
                ->with(['error' => 'Not found']);
        }

        $course_id = $record->training_courses_id;

        $record->delete();

        return redirect()->route('training_courses.details', $course_id)
            ->with(['success' => 'Student removed successfully']);
    }
}