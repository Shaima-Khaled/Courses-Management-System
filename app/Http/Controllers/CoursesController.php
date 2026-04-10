<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CreateCourseValidationRequest;
use App\Models\Courses;
use App\Models\countries;

class CoursesController extends Controller
{
    public function index()
    {
        $data = Courses::all();
       
        return view('courses.index', ['data' => $data]);
    }


    public function edit($id)
    {
        $data = Courses::find($id);
        if (empty($data)) {
            return redirect()->route('courses.index')->with(['error' => 'Sorry unable to access the requested data']);
        }
        return view('courses.edit', ['data' => $data]);
    }

    public function delete($id)
    {
        Courses::where('id', $id)->delete();
        return redirect()->route('courses.index');
    }

    public function create()
    {
        return view('courses.create');
    }

    // public function store(Request $request)
    // {
    //     // حفظ البيانات
    // }
    public function store(CreateCourseValidationRequest $request)
    {
        $counter = Courses::where('name', '=', $request->name)->count();
        if ($counter > 0) {
            return redirect()->back()->with(['error' => 'sorry the name is already registered'])->withInput();
        }
        $course = new Courses();
        $course->name = $request->name;
        $course->active = $request->active;
        $course->save();
        return redirect()->route('courses.index')->with(['success' => 'Data added successfully']);
    }

    public function update($id, CreateCourseValidationRequest $request)
    {

        $dataCourse = Courses::find($id);
        if (empty($dataCourse)) {
            return redirect()->route('courses.index')->with(['error' => 'Sorry unable to access the requested data']);
        }
        $dataCourse['name'] = $request->name;
        $dataCourse['active'] = $request->active;
        $dataCourse->save();
        return redirect()->route('courses.index')->with(['success' => 'The data has been updated sucessfully']);
    }

    public function destroy($id)
    {
        $dataCourse = Courses::find($id);
        if (empty($dataCourse)) {
            return redirect()->route('courses.index')->with(['error' => 'Sorry unable to access the requested data']);
        }
        $dataCourse->delete();
        return redirect()->route('courses.index')->with(['success' => 'The data has been delete sucessfully']);
    }
}
