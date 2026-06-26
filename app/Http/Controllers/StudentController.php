<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateStudentRequest;
use App\Models\Countries;
use Illuminate\Http\Request;
use App\Models\Students;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        $data = Students::with('country')->get();
        if (!empty($data)) {
            foreach ($data as $info) {
                $info->country_name = Countries::where('id', '=', $info->country_id)->value('name');
            }
        }
        return view('students.index', ['data' => $data]);
    }


    public function create()
    {
        $countries = Countries::select('id', 'name')->where("active", 1)->get();
        return view('students.create', ['countries' => $countries]);
    }


    public function store(CreateStudentRequest $request)
    {
        
        // Create User Account
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'student'
        ]);

        // Create Student
        $student = new Students();

        $student->user_id = $user->id;
        $student->name = $request->name;
        $student->country_id = $request->country_id;
        $student->nationalID = $request->nationalID;
        $student->phone = $request->phone;
        $student->address = $request->address;
        $student->notes = $request->notes;
        $student->active = $request->active;

        // Upload Image
        if ($request->has('photo')) {

            $image = $request->photo;

            $extension = strtolower($image->extension());

            $filename = time() . rand(1, 1000) . "." . $extension;

            $image->move('uploads', $filename);

            $student->image = $filename;
        }

        $student->save();

        return redirect()
            ->route('students.index')
            ->with(['success' => 'Student and user account created successfully']);
    }


    public function edit($id)
    {
        $data = Students::find($id);
        if (empty($data)) {
            return redirect()->route('students.index')->with(['error' => 'Sorry unable to access the requested data']);
        }
        $countries = Countries::select('id', 'name')->where("active", 1)->get();
        return view('students.edit', ['data' => $data, 'countries' => $countries]);
    }


    public function update($id, Request $request)
    {

        $dataStudents = Students::find($id);
        if (empty($dataStudents)) {
            return redirect()->route('students.index')->with(['error' => 'Sorry unable to access the requested data']);
        }
        $dataStudents->name = $request->name;
        $dataStudents->country_id = $request->country_id;
        $dataStudents->nationalID = $request->nationalID;
        $dataStudents->phone = $request->phone;
        $dataStudents->address = $request->address;
        $dataStudents->notes = $request->notes;
        $dataStudents->active = $request->active;
        $dataStudents->save();


        $user = User::find($dataStudents->user_id);
        if ($user) {$user->name = $request->name;
            $user->save();
        }


        if ($request->has('photo')) {
            $image = $request->photo;
            $extension = strtolower($image->extension());
            $filename = time() . rand(1, 1000) . "." . $extension;
            $image->move('uploads', $filename);
            $dataStudents->image = $filename;
            $dataStudents->save();
        }


        return redirect()->route('students.index')->with(['success' => 'The data has been updated sucessfully']);
    }

    public function destroy($id)
    {
        $dataStudents = Students::find($id);
        if (empty($dataStudents)) {
            return redirect()->route('students.index')->with(['error' => 'Sorry unable to access the requested data']);
        }

        User::find($dataStudents->user_id)?->delete();
        $dataStudents->delete();
        return redirect()->route('students.index')->with(['success' => 'The data has been delete sucessfully']);
    }
}
