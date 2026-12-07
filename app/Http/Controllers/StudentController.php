<?php

namespace App\Http\Controllers;

use App\Models\Academic_Year;
use App\Models\Classes;
use App\Models\User;
use App\Models\FeeStructure;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $academic_years = Academic_Year::get();
        $classes = Classes::get();

        $data = User::with(['class', 'academicYear'])->where('role', 'student');
        if ($request->filled('class_id')) {
            $data->where('class_id', $request->class_id);
        }
        if ($request->filled('academic_year_id')) {
            $data->where('academic_year_id', $request->academic_year_id);
        }
        $data = $data->get();


        return view('admin.students.students_table', compact(['data', 'academic_years', 'classes']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $academic_years = Academic_Year::get();
        $classes = Classes::get();


        return view('admin.students.students', compact(['academic_years', 'classes']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'photo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5000',
                'academic_year_id' => 'required',
                'class_id' => 'required',
                'student_name' => 'required',
                'father_name' => 'required',
                'parent_phone' => 'required',
                'admission_date' => 'required',



            ],
            [
                'academic_year_id.required' => 'Select any Academic year',
                'class_id.required' => 'Select any class',

            ]
        );
        $image_path = null;

        if ($request->hasFile('photo')) {

            $image_path = $request->file('photo')->store('students', 'public');
        }
        User::create([
            'academic_year_id' => $request->academic_year_id,
            'class_id' => $request->class_id,
            'admission_date' => $request->admission_date,
            'student_name' => $request->student_name,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'father_name' => $request->father_name,
            'parent_phone' => $request->parent_phone,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'student',
            'photo' => $image_path

        ]);
        return redirect()->route('students.create')->with('success', 'Student Details Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = User::with(['class', 'academicYear'])->find($id);
        return view('admin.students.student_view', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $classes = Classes::get();
        $academic_years = Academic_Year::get();
        $data = User::with(['class', 'academicYear'])->find($id);
        return view('admin.students.student_update', compact(['classes', 'academic_years', 'data']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = User::find($id);
        $request->validate(
            [
                'photo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5000',
                'academic_year_id' => 'required',
                'class_id' => 'required',
                'student_name' => 'required',
                'roll_no' => 'numeric',
                'father_name' => 'required',
                'parent_phone' => 'required',
                'admission_date' => 'required',
                'email' => 'nullable|email',
                'password' => 'nullable',
                'phone' => 'required',
                'father_cnic' => 'required|numeric|digits:13',
                'gender' => 'required',
                'b_form_no' => 'required|numeric|digits:13',
                'address' => 'required',
                'date_of_birth' => 'required',


            ],
            [
                'academic_year_id.required' => 'Select any Academic year',
                'class_id.required' => 'Select any class',

            ]
        );
        $image_path = $request->photo;
        if ($request->hasfile('photo')) {
            if ($request->photo && file_exists('storage/' . $request->photo)) {
                unlink(public_path('storage/' . $request->photo));
            }
            $image_path = $request->file('photo')->store('students', 'public');
        }

        User::find($id)->update([
            'academic_year_id' => $request->academic_year_id,
            'class_id' => $request->class_id,
            'photo' => $image_path,
            'admission_date' => $request->admission_date,
            'student_name' => $request->student_name,
            'roll_no' => $request->roll_no,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'b_form_no' => $request->b_form_no,
            'email' => $request->email,
            'password' => $request->password,
            'phone' => $request->phone,
            'father_name' => $request->father_name,
            'address' => $request->address,
            'parent_phone' => $request->parent_phone,
            'father_cnic' => $request->father_cnic,


        ]);
        return redirect()->route('students.index')->with('success', 'Student Details Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function status(string $id)
    {
        $data = User::find($id);
        if ($data->status == 1) {
            $data->update([
                'status' => 0
            ]);
        } else {
            $data->update([
                'status' => 1
            ]);
        }
         return redirect()->route('students.index');
    }
    public function destroy(string $id)
    {
        $student = User::find($id);
        if ($student->photo && file_exists('storage/' . $student->photo))
            unlink(public_path('storage/' . $student->photo));
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student Details Deleted Successfully');
    }
}
