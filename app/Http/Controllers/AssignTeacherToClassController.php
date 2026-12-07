<?php

namespace App\Http\Controllers;

use App\Models\AsignSubject;
use App\Models\AssignTeacherToClass;
use App\Models\Classes;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class AssignTeacherToClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $teachers = Teacher::get();
        $classes = Classes::get();
        $subjects = Subject::get();
        $data = AssignTeacherToClass::with('subject', 'teacherData', 'class');

        if ($request->filled('class_id')) {
            $data->where('class_id', $request->class_id);
        }
        if ($request->filled('subject_id')) {
            $data->where('subject_id', $request->subject_id);
        }
        if ($request->filled('teacher')) {
            $data->where('teacher', $request->teacher);
        }
        $data = $data->get();

        return view('admin.assign_teacher_to_class.assign_teacher_to_class_table', compact(['data', 'teachers', 'classes', 'subjects']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = Classes::all();
        $subjects = Subject::all();
        $teachers = Teacher::all();
        return view('admin.assign_teacher_to_class.assign_teacher_to_class', compact(['classes', 'subjects', 'teachers']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required',
            'teacher' => 'required',
            'subject_id' => 'required'
        ], [
            'class_id.required' => 'Select any Class',
            'teacher.required' => 'Select any Teacher',
            'subject_id.required' => 'Select any Subject'
        ]);
        AssignTeacherToClass::updateOrCreate([
            'class_id' => $request->class_id,

            'subject_id' => $request->subject_id
        ], [
            'teacher' => $request->teacher,
        ]);
        return redirect()->route('assignTeacherToClass.create')->with('success', 'Teacher Assigned to Class and Subject Successfully!');
    }
    public function getSubjects(string $id)
    {
        $subjects = AsignSubject::with('subject')->where('class_id', $id)->get();
        return response()->json($subjects);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $teachers = Teacher::get();
        $classes = Classes::get();
        $data = AssignTeacherToClass::find($id);
        $subjects =AsignSubject::with('subject')->where('class_id', $data->class_id)->get();
      
        return view('admin.assign_teacher_to_class.assign_teacher_to_class_update', compact(['data', 'classes', 'subjects', 'teachers']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'class_id' => 'required',
            'teacher' => 'required',
            'subject_id' => 'required'
        ], [
            'class_id.required' => 'Select any Class',
            'teacher.required' => 'Select any Teacher',
            'subject_id.required' => 'Select any Subject'
        ]);

         AssignTeacherToClass::updateOrCreate([
            'class_id' => $request->class_id,

            'subject_id' => $request->subject_id
        ], [
            'teacher' => $request->teacher,
        ]);
          return redirect()->route('assignTeacherToClass.index')->with('success', 'Teacher Assigned to Class and Subject Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        AssignTeacherToClass::find($id)->delete();
        return redirect()->route('assignTeacherToClass.index')->with('success', 'Teacher Assigned to Class and Subject Deleted Successfully!');
    }
}
