<?php

namespace App\Http\Controllers;

use App\Models\Academic_Year;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Academic_Year::latest('id')->get();
        return view('admin.academic_year.academic_year_table', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.academic_year.academic_year');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'Academic_Year' => 'required'
        ]);
        Academic_Year::updateOrCreate(['Academic_Year' => $request->Academic_Year], ['Academic_Year' => $request->Academic_Year]);
        return redirect()->route('academicYear.create')->with('success', 'Academic Year Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Academic_Year $academic_Year)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Academic_Year::find($id);
        return view('admin.academic_year.academic_year_update', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'Academic_Year' => 'required'
        ]);
        Academic_Year::find($id)->update([
            'Academic_Year' => $request->Academic_Year
        ]);
        return redirect()->route('academicYear.index')->with('success', 'Academic Year Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Academic_Year::find($id)->delete();
        return redirect()->route('academicYear.index')->with('success', 'Academic Year Deleted Successfully');
    }
}
