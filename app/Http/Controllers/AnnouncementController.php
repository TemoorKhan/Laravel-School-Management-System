<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Announcement::latest()->get();
        return view('admin.announcement.announcements_table', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.announcement.announcement');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'announcement' => 'required',
            'type' => 'required'
        ]);
        Announcement::create([
            'announcement' => $request->announcement,
            'type' => $request->type
        ]);
        return redirect()->route('announcement.create')->with('success', 'Announcement Create Successfully');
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
        $data = Announcement::find($id);
        return view('admin.announcement.announcements_update', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'announcement' => 'required',
            'type' => 'required'
        ]);
        Announcement::find($id)->update([
            'announcement' => $request->announcement,
            'type' => $request->type

        ]);
        return redirect()->route('announcement.index')->with('success', 'Announcement Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Announcement::find($id)->delete();
        return redirect()->route('announcement.index')->with('success', 'Announcement Deleted Successfully');
    }
}
