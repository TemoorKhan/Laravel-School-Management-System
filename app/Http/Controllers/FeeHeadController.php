<?php

namespace App\Http\Controllers;


use App\Models\FeeHead;
use Illuminate\Http\Request;

class FeeHeadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = feeHead::get();
        return view('admin.fee_head.fee_head_table', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.fee_head.fee_head');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $Fee_Head = $request->validate([
            'Fee_Head' => 'required'
        ]);
        feeHead::updateOrCreate(['Fee_Head' => $request->Fee_Head], ['Fee_Head' => $request->Fee_Head]);
        return redirect()->route('feeHead.create')->with('success', 'Fee Head Added Successfully');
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
        $data = feeHead::find($id);
        return view('admin.fee_head.fee_head_update', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'Fee_Head' => 'required'
        ]);
        FeeHead::find($id)->update([
            'Fee_Head' => $request->Fee_Head
        ]);
        return redirect()->route('feeHead.index')->with('success', 'Fee Head Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        FeeHead::find($id)->delete();
        return redirect()->route('feeHead.index')->with('success', 'Fee Head Deleted Successfully');
    }
}
