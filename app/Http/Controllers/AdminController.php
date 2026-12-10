<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Classes;
use App\Models\StudentFee;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }
    public function register(Request $request)
    {
        $user = User::updateOrCreate([

            'email' => 'admin@gmail.com',

        ], [
            'name' => 'admin',
            'role' => 'admin',
            'password' => 'admin',

        ]);
    }
    public function authenticate(Request $request)
    {

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        if (Auth::guard('admin')->attempt($credentials)) {
            if (Auth::guard('admin')->user()->role != 'admin') {
                Auth::guard('admin')->logout();
                return redirect()->route('admin.login')->with('error', 'You are not an administrator');
            }
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('admin.login')->with('error', 'Something went wrong');
        }
    }
    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login')->with('error', 'Logout admin successfully');
    }
    public function dashboard()
    {
        $students = User::where('role', 'student')->count();
        $teachers = Teacher::where('role', 'teacher')->count();
        $classes = Classes::count();
        $feeCollected = StudentFee::whereBetween('created_at', [
            now()->startOfMonth(),
            now()->endOfMonth(),
        ])->sum('paid_amount');
        $recentPayments = StudentFee::with('student')->latest('id')->take(3)->get();
        $annoucements = Announcement::latest('id')->take(3)->get();

        return view('admin.dashboard', compact(['students', 'teachers', 'feeCollected', 'classes', 'recentPayments', 'annoucements']));
    }
    public function form()
    {
        return view('admin.form');
    }
    public function table()
    {
        return view('admin.table');
    }
}
