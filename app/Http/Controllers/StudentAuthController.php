<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\AssignTeacherToClass;
use App\Models\TimeTable;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StudentAuthController extends Controller
{
    public  function showLoginForm()
    {
        return view('students.student_login');
    }

    public  function login(Request $request)
    {

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        if (Auth::Attempt($credentials)) {
            if (Auth::user()->role != 'student') {
                Auth::logout();
                return redirect()->route('showLoginForm')->with('error', 'You are not a student');
            }

            return redirect()->route('student.dashboard');
        } else {
            return redirect()->route('showLoginForm')->with('error', 'Something went wrong');
        }
    }
    public function dashboard()
    {
        $announcements = Announcement::latest()->whereIn('type', ['all', 'student'])->get();
        return view('students.dashboard', compact('announcements'));
    }

    public function classSchedule()
    {
        $student_class = Auth::user()->class_id;
        $data = AssignTeacherToClass::with(['subject', 'class', 'teacherData'])->where('class_id', $student_class)->get();
        return view('students.student_class_schedule', compact('data'));
    }


    public function timeTable()
    {
        $studentclass = Auth::user()->class_id;
        $data = TimeTable::with(['class', 'subject', 'day'])->where('class_id', $studentclass)->get()->groupBy('day.day');;
        return view('students.timeTable', compact('data'));
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('showLoginForm')->with('error', 'Logout Student Successfully');
    }
    public function changePassword()
    {
        return view('students.student_changePassword');
    }
    public function updatePassword(Request $request)
    {

        $request->validate([
            'old_password' => 'required',
            'password_confirmation' => 'required|same:new_password',
            'new_password' => 'required'
        ]);
        if (Hash::check($request->old_password, Auth::user()->password)) {
            User::find(Auth::user()->id)->update([
                'password' => $request->new_password
            ]);
            return redirect()->route('student.dashboard')->with('success', 'Your Password Changed Successfully');
        } else {
            return redirect()->route('student.changePassword')->with('error', 'You Enter Wrong Existing Password Please Enter Valid Password');
        }
    }
}
