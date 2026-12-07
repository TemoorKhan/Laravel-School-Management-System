<?php

namespace App\Http\Controllers;

use App\Models\Academic_Year;
use App\Models\Classes;
use App\Models\FeeHead;
use App\Models\FeeStructure;
use Illuminate\Http\Request;

class FeeStructureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $academic_years = Academic_Year::get();
        $classes = Classes::get();
        $data = FeeStructure::with(['feeHead', 'academic_year', 'class']);
        if ($request->filled('class_id')) {
            $data->where('class_id', $request->class_id);
        }
        if ($request->filled('academic_year_id')) {
            $data->where('academic_year_id', $request->academic_year_id);
        }
        $data = $data->get();
        return view('admin.fee_structure.fee_structure_table', compact('data', 'academic_years', 'classes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $academic_years = Academic_Year::get();
        $classes = Classes::get();
        $feeHeads = FeeHead::get();
        return view('admin.fee_structure.fee_structure', compact('academic_years', 'classes', 'feeHeads'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'class_id' => 'required',
                'academic_year_id' => 'required',
                'fee_head_id' => 'required',
                'january' => 'nullable|numeric',
                'february' => 'nullable|numeric',
                'march' => 'nullable|numeric',
                'april' => 'nullable|numeric',
                'may' => 'nullable|numeric',
                'june' => 'nullable|numeric',
                'july' => 'nullable|numeric',
                'auguest' => 'nullable|numeric',
                'september' => 'nullable|numeric',
                'october' => 'nullable|numeric',
                'november' => 'nullable|numeric',
                'december' => 'nullable|numeric',
            ],
            [
                'class_id.required' => 'Select any Class',
                'academic_year_id.required' => 'Select any Academic Year',
                'fee_head_id.required' => 'Select any Fee Head',

            ]
        );
        FeeStructure::updateOrCreate([
            'class_id' => $request->class_id,
            'academic_year_id' => $request->academic_year_id,
            'fee_head_id' => $request->fee_head_id,
        ], [
            'january' => $request->january,
            'february' => $request->february,
            'march' => $request->march,
            'april' => $request->april,
            'may' => $request->may,
            'june' => $request->june,
            'july' => $request->july,
            'auguest' => $request->auguest,
            'september' => $request->september,
            'october' => $request->october,
            'november' => $request->november,
            'december' => $request->december,
        ]);
        return redirect()->route('feeStructure.create')->with('success', 'Fee Structure Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = FeeStructure::find($id);
        $academic_years = Academic_Year::get();
        $classes = Classes::get();
        $feeHeads = FeeHead::get();
        return view('admin.fee_structure.fee_structure_update', compact(['data', 'academic_years', 'classes', 'feeHeads']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        FeeStructure::find($id)->update([
            'class_id' => $request->class_id,
            'academic_year_id' => $request->academic_year_id,
            'fee_head_id' => $request->fee_head_id,
            'january' => $request->january,
            'february' => $request->february,
            'march' => $request->march,
            'april' => $request->april,
            'may' => $request->may,
            'june' => $request->june,
            'july' => $request->july,
            'auguest' => $request->auguest,
            'september' => $request->september,
            'october' => $request->october,
            'november' => $request->november,
            'december' => $request->december,
        ]);
        return redirect()->route('feeStructure.index')->with('success', 'Fee Structure Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        FeeStructure::find($id)->delete();
        return redirect()->route('feeStructure.index')->with('success', 'Fee Structure Deleted Successfully');
    }
}
