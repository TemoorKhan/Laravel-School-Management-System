<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data=Subject::latest()->get();
        return view('admin.subject.subject_list',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.subject.subjects');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|unique:subjects,subject',
            'type' => 'required',
        ]);
        Subject::create([
            'subject' => $request->subject,
            'type' => $request->type
        ]);
        return redirect()->route('subjects.create')->with('success', 'Subject Created Successfully');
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
        $data=Subject::find($id);
        return view('admin.subject.subject_update',compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $request->validate([
        'subject'=>'required|unique:subjects,subject,'.$id,
        'type'=>'required'
       ]);
       Subject::find($id)->update([
        'subject'=>$request->subject,
        'type'=>$request->type
       ]);
        return redirect()->route('subjects.index')->with('success', 'Subject Updated Successfully');
        }
        
        /**
         * Remove the specified resource from storage.
        */
        public function destroy(string $id)
        {
            Subject::find($id)->delete();
            return redirect()->route('subjects.index')->with('success', 'Subject Deleted Successfully');
    }
}
