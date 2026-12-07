<?php

namespace App\Http\Controllers;

use App\Models\AsignSubject;
use App\Models\AssignTeacherToClass;
use App\Models\Classes;
use App\Models\Day;
use App\Models\Subject;
use App\Models\TimeTable;
use Illuminate\Http\Request;

class TimeTableController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $classes = Classes::all();
        $subjects = Subject::all();
        // $teachers = AssignTeacherToClass::with('teacherData')->get();

        $data = TimeTable::with(['class', 'subject', 'day']);
        if ($request->filled('class_id')) {
            $data->where('class_id', $request->class_id);
        }
        if ($request->filled('subject_id')) {
            $data->where('subject_id', $request->subject_id);
        }

        $data = $data->latest()->get();
        return view('admin.time_table.time_table_table', compact(['data', 'classes', 'subjects']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = Classes::all();
        $subjects = Subject::all();
        $days = Day::all();
        return view('admin.time_table.time_table', compact(['classes', 'subjects', 'days']));
    }
    public function getSubjects(String $id)
    {
        $subjects = AsignSubject::with('subject')->where('class_id', $id)->get();
        return response()->json($subjects);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required',
            'subject_id' => 'required',

        ], [
            'class_id.required' => 'Select any Class',
            'subject_id.required' => 'Select any Subject'

        ]);
        $class_id = $request->class_id;
        $subject_id = $request->subject_id;

        foreach ($request->timetable as $timetable) {
            $day_id = $timetable['day_id'];
            $start_time = $timetable['start_time'];
            $end_time = $timetable['end_time'];
            $room = $timetable['room'];



            if (!empty($start_time) && !empty($end_time)) {
                TimeTable::updateOrCreate(
                    [
                        'class_id' => $class_id,
                        'subject_id' => $subject_id,
                        'day_id' => $day_id,

                    ],
                    [

                        'start_time' => $start_time,
                        'end_time' => $end_time,
                        'room' => $room

                    ]
                );
            }
        }
        return redirect()->route('time_table.create')->with('success', 'Time  Table For Class Added Successfully');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        TimeTable::find($id)->delete();
        return redirect()->route('time_table.index')->with('success', '');
    }
}
