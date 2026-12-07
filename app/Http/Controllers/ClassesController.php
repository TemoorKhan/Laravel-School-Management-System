<?php

namespace App\Http\Controllers;


use App\Models\Classes;
use Illuminate\Http\Request;

class ClassesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Classes::latest('id')->get();
        return view('admin.classes.classes_table', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.classes.classes');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $class = $request->validate([
            'class' => 'required|unique:classes,class'
        ]);
        Classes::updateOrCreate(
        ['Class' => $request->class],
        ['Class' => $request->class]
        );
        return redirect()->route('classes.create')->with('success', 'Class Added Successfully');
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
        $data = Classes::find($id);
        return view('admin.classes.classes_update', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'Class' => 'required|unique:classes,Class,' . $id,
        ]);
        Classes::find($id)->update([
            'Class' => $request->Class
        ]);
        return redirect()->route('classes.index')->with('success', 'Class Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Classes::find($id)->delete();
        return redirect()->route('classes.index')->with('success', 'Class Deleted Successfully');
    }
}
