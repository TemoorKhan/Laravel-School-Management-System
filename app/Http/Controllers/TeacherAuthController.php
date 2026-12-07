<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\AssignTeacherToClass;
use App\Models\Teacher;
use App\Models\TimeTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TeacherAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('teachers.teacher_login');
    }


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',

        ]);
        if (Auth::guard('teacher')->attempt($credentials)) {
            if (Auth::guard('teacher')->user()->role != 'teacher') {
                Auth::guard('teacher')->logout();
                return redirect()->route('teacher.showLoginForm')->with('error', 'Unautherize User. Access denied!');
            }
            return redirect()->route('teacher.dashboard');
        } else {
            return redirect()->route('teacher.showLoginForm')->with('error', 'Something Went Wrong');
        }
    }
    public function dashboard()
    {
        $announcements = Announcement::latest()->whereIn('type', ['all', 'teachers'])->get();
        return view('teachers.teacher_dashboard', compact('announcements'));
    }
    public function teacherAllocation()
    {
        $teacher_id = Auth::guard('teacher')->user()->id;
        $data = AssignTeacherToClass::with(['class', 'subject', 'teacherData'])
            ->where('teacher', $teacher_id)
            ->get();
        return view('teachers.teacherAllocation', compact('data'));
    }

    public function timeTable()
    {
        $teacher = Auth::guard('teacher')->user();
        $allocations = AssignTeacherToClass::where('teacher', $teacher->id)->get();
        $data = collect();

        foreach ($allocations as $allocation) {
            $entries = TimeTable::with(['class', 'subject', 'day'])
                ->where('class_id', $allocation->class_id)
                ->where('subject_id', $allocation->subject_id)
                ->get();

            $data = $data->concat($entries);
        }
        $data = $data->groupBy('day.day');
        return view('teachers.teacher_timeTable', compact('data'));
    }


    public function changePassword(Request $request)
    {
        return view('teachers.teacher_change_password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password_confirmation' => 'required|same:new_password',
            'new_password' => 'required'
        ]);

        if (Hash::check($request->old_password, Auth::guard('teacher')->user()->password)) {
            Teacher::find(Auth::guard('teacher')->user()->id)->update([
                'password' => $request->new_password
            ]);
            return redirect()->route('teacher.dashboard')->with('success', 'Your Password Changed Successfully');
        } else {
            return redirect()->route('teacher.changePassword')->with('error', 'Your Entered Wrong Password');
        }
    }

    public function logout()
    {
        Auth::guard('teacher')->logout();
        return redirect()->route('teacher.showLoginForm')->with('error', 'Logged out Successfully!');
    }
}
