<?php

namespace App\Http\Controllers;

use App\Models\AsignSubject;
use App\Models\Classes;
use App\Models\Subject;
use Illuminate\Http\Request;

class AsignSubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $classes=Classes::all();
     $data = AsignSubject::with(['class','subject']);

     if($request->filled('class_id')){
        $data->where('class_id',$request->class_id);
     }
     $data=$data->orderby('id','desc')->get();

     return view('admin.Aasign_subjects.asign_subject_table',compact('data','classes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = Classes::all();
        $subjects = Subject::all();

        return view('admin.Aasign_subjects.asign_subject', compact(['classes', 'subjects']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required',
            'subject_id' => 'required'
        ], [
            'subject_id.required' => 'Select any Subject'

        ]);
        foreach ($request->subject_id as $subject_id) {
            AsignSubject::updateOrCreate([
                'class_id' => $request->class_id,
                'subject_id' => $subject_id,
            ],[
                 'class_id' => $request->class_id,
                'subject_id' => $subject_id,
            ]);
        }

        return redirect()->route('assign_subject.create')->with('success', 'Subjects Assign To Class Successfully');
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
        $classes=Classes::all();
        $subjects=Subject::all();
        $data=AsignSubject::with(['class','subject'])->find($id);
       return view('admin.Aasign_subjects.asign_subject_update',compact(['data','classes','subjects']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'class_id'=>'required',
            'subject_id'=>'required'
        ]);
        AsignSubject::find($id)->update([
            'class_id'=>$request->class_id,
            'subject_id'=>$request->subject_id,
        ]);
         return redirect()->route('assign_subject.index')->with('success', 'Subject Updated To Class Successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       AsignSubject::find($id)->delete();
       return redirect()->route('assign_subject.index')->with('success', 'Subject removed From Class Successfully');
    }
}
