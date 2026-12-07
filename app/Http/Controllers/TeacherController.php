<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Teacher::latest()->get();
        return view('admin.teachers.teachers_table', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.teachers.teacher');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required',
            'phone' => 'required|',
            'gender' => 'required',
        ]);
        $image_path = null;
        if ($request->hasFile('photo')) {
            $image_path = $request->file('photo')->store('Teachers', 'public');
        }
        $cv_path = null;
        if ($request->hasFile('cv')) {
            $cv_path = $request->file('cv')->store('Teachers', 'public');
        }

        Teacher::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'qualification' => $request->qualification,
            'specialization' => $request->specialization,
            'photo' => $image_path,
            'cv' => $cv_path
        ]);
        return redirect()->route('teachers.create')->with('success', 'Teacher Details Added Successfully');
    }

    public function status(string $id)
    {
        $data = Teacher::find($id);
        if ($data->status == 'active') {
            $data->update(['status' => 'inactive']);
        } else {
            $data->update(['status' => 'active']);
        }

        return redirect()->route('teachers.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Teacher::find($id);
        return view('admin.teachers.teacher_view', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Teacher::find($id);
        return view('admin.teachers.teacher_update', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Teacher::find($id);
        $request->validate([
            'name' => 'required',
            'email' => 'required',

            'phone' => 'required',
            'gender' => 'required',
            'cnic' => 'required',
            'date_of_birth' => 'required',
            'Address' => 'required',
            'qualification' => 'required',
            'specialization' => 'required',
            'experience' => 'required',
           

        ]);

        $image_path = $request->photo;
        if ($request->hasfile('photo')) {
            if ($request->photo && file_exists('photo')) {
                unlink(public_path('storage/'.$image_path));
            }

            $image_path = $request->file('photo')->store('Teachers', 'public');
        }

        $cv_path = $request->cv;
        if ($request->hasfile('cv')) {
            if ($request->cv && file_exists('cv')) {
                unlink(public_path('storage/'.$cv_path));
            }

            $cv_path = $request->file('cv')->store('Teachers', 'public');
        }

        $data->update([

            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'cnic' => $request->cnic,
            'date_of_birth' => $request->date_of_birth,
            'Address' => $request->Address,
            'qualification' => $request->qualification,
            'specialization' => $request->specialization,
            'experience' => $request->experience,
            'photo' => $image_path,
            'cv' => $cv_path
        ]);
        return redirect()->route('teachers.index')->with('success', 'Teacher Details Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Teacher::find($id);
        if ($data->photo && file_exists('photo')) {
            unlink(public_path('storage/' . $data->photo));
        }
        if ($data->cv && file_exists('cv')) {
            unlink(public_path('storage/' . $data->cv));
        }
        $data->delete();
        return redirect()->route('teachers.index')->with('success', 'Teacher Details Deleted Successfully');
    }
}
