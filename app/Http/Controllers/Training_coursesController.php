<?php

namespace App\Http\Controllers;

use App\Http\Requests\createtraingcourse;
use App\Http\Requests\DOAddStudentToCourse;
use App\Models\Courses;
use App\Models\Students;
use Illuminate\Http\Request;
use App\Models\Training_courses;
use App\Models\Training_courses_enrolments;

class Training_coursesController extends Controller
{
    public function index()
    {
        $data = Training_courses::all();
        if (!empty($data)) {
            foreach ($data as $info) {
                $info->course_name = Courses::where('id', '=', $info->courseID)->value('name');
            }
        }
        return view('training_courses.index', ['data' => $data]);
    }

    public function create()
    {
        $courses = Courses::select('id', 'name')->where("active", 1)->get();
        return view('training_courses.create', ['Courses' => $courses]);
    }

    public function store(createtraingcourse $request)
    {
        $student = new Training_courses();
        $student->courseID  = $request->courseID;
        $student->start_date = $request->start_date;
        $student->end_date = $request->end_date;
        $student->price = $request->price;
        $student->notes = $request->notes;
        $student->save();

        return redirect()->route('training_courses.index')->with(['success' => 'Data added successfully']);
    }

    public function edit($id)
    {
        $data = Training_courses::find($id);
        if (empty($data)) {
            return redirect()->route('training_courses.index')->with(['error' => 'Sorry unable to access the requested data']);
        }

        $courses = Courses::select('id', 'name')->where("active", 1)->get();
        return view('training_courses.edit', ['data' => $data, 'Courses' => $courses]);
    }

    public function update($id, createtraingcourse $request)
    {
        $dataTraining = Training_courses::find($id);
        if (empty($dataTraining)) {
            return redirect()->route('training_courses.index')->with(['error' => 'Sorry unable to access the requested data']);
        }

        $dataTraining->courseID  = $request->courseID;
        $dataTraining->start_date = $request->start_date;
        $dataTraining->end_date = $request->end_date;
        $dataTraining->price = $request->price;
        $dataTraining->notes = $request->notes;
        $dataTraining->save();

        return redirect()->route('training_courses.index')->with(['success' => 'The data has been updated sucessfully']);
    }

    public function destroy($id)
    {
        $dataTraining = Training_courses::find($id);
        if (empty($dataTraining)) {
            return redirect()->route('training_courses.index')->with(['error' => 'Sorry unable to access the requested data']);
        }

        $dataTraining->delete();

        return redirect()->route('training_courses.index')->with(['success' => 'The data has been delete sucessfully']);
    }

    public function details($id)
    {
        $dataTraining = Training_courses::find($id);
        if (empty($dataTraining)) {
            return redirect()->route('training_courses.index')->with(['error' => 'Sorry unable to access the requested data']);
        }

        $dataTraining['course_name'] = Courses::where('id', '=', $dataTraining['courseID'])->value('name');

        $dataTraining['StudentCounter'] = Training_courses_enrolments::where('training_courses_id', $id)->count();

        $training_courses_enrolments = Training_courses_enrolments::select("*")
            ->where('training_courses_id', $id)
            ->get();

        if (!empty($training_courses_enrolments)) {
            foreach ($training_courses_enrolments as $info) {
                $info->student_name = Students::where('id', '=', $info->StudentID)->value('name');
            }
        }

        return view('training_courses.details', [
            'data' => $dataTraining,
            'training_courses_enrolments' => $training_courses_enrolments
        ]);
    }

    public function AddStudentToTrainingCourses($id)
    {
        $dataTraining = Training_courses::find($id);
        if (empty($dataTraining)) {
            return redirect()->route('training_courses.index')->with(['error' => 'Sorry unable to access the requested data']);
        }

        $students = Students::select('id', 'name')->where("active", 1)->get();

        return view('training_courses.AddStudentToTrainingCourses', [
            'Students' => $students,
            'data' => $dataTraining
        ]);
    }

    public function DOAddStudentToTrainingCourses($id, DOAddStudentToCourse $request)
    {
        $dataTraining = Training_courses::find($id);
        if (empty($dataTraining)) {
            return redirect()->route('training_courses.index')->with(['error' => 'Sorry unable to access the requested data']);
        }

        $StudentCounter = Training_courses_enrolments::where('training_courses_id', $id)
            ->where('StudentID', '=', $request->StudentID)
            ->count();

        if ($StudentCounter > 0) {
            return redirect()->route('training_courses.details', $id)->with(['error' => 'Sorry the student is already registered']);
        }

        $dataToInsert['training_courses_id'] = $id;
        $dataToInsert['StudentID'] = $request->StudentID;
        $dataToInsert['enrolments_date'] = $request->enrolments_date;

        Training_courses_enrolments::create($dataToInsert);

        return redirect()->route('training_courses.details', $id)->with(['success' => 'Student successfully added']);
    }

    public function DeleteStudentFromTrainingCourses($id)
    {
        $data_training_courses_enrolments = Training_courses_enrolments::find($id);

        if (empty($data_training_courses_enrolments)) {
            return redirect()->route('training_courses.index')->with(['error' => 'Sorry unable to access the requested data']);
        }

        $data_training_courses_enrolments->delete();

        return redirect()->route(
            'training_courses.details',
            $data_training_courses_enrolments['training_courses_id']
        )->with(['success' => 'Student successfully delete']);
    }
}
