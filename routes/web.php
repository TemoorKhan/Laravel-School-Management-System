<?php

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AsignSubjectController;
use App\Http\Controllers\AssignTeacherToClassController;
use App\Http\Controllers\ClassesController;
use App\Http\Controllers\FeeHeadController;
use App\Http\Controllers\FeeStructureController;
use App\Http\Controllers\StudentAuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentFeeController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherAuthController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TimeTableController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login_portal');
});


//Admin Routes
Route::get('/admin/register', [AdminController::class, 'register'])->name('admin.register');
Route::get('/admin/login', [AdminController::class, 'login'])->name('admin.login')->middleware('Adminredirect');
Route::post('/admin/login', [AdminController::class, 'authenticate'])->name('admin.authenticate');
Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard')->middleware('AdminAuth');
Route::get('/admin/form', [AdminController::class, 'form'])->name('admin.form');
Route::get('/admin/table', [AdminController::class, 'table'])->name('admin.table');



// Admin.Academic Year Routes
Route::resource('admin/academicYear', AcademicYearController::class)->middleware('AdminAuth');

// Admin.Class Management Routes
Route::resource('admin/classes', ClassesController::class)->middleware('AdminAuth');

// Admin.Fee Head Management Routes
Route::resource('admin/feeHead', FeeHeadController::class)->middleware('AdminAuth');

// Admin.Fee Structure Routes
Route::resource('admin/feeStructure', FeeStructureController::class)->middleware('AdminAuth');

// Admin.Student Routes
Route::resource('admin/students', StudentController::class)->middleware('AdminAuth');
Route::post('admin/students/status/{id}', [StudentController::class, 'status'])->name('student.status')->middleware('AdminAuth');


// Admin.Student Fee Routes
Route::resource('admin.student_fee', StudentFeeController::class)->middleware('AdminAuth');
Route::get('admin/student_fee_details/{id?}', [StudentFeeController::class, 'feeDetails'])->name('student.feedetails')->middleware('AdminAuth');
Route::get('admin/student_fee/{id}', [StudentFeeController::class, 'studentFee'])->name('student.studentFee')->middleware('AdminAuth');
Route::get('admin/student_feePrint/{id}', [StudentFeeController::class, 'feePrint'])->name('student.feePrint')->middleware('AdminAuth');

// Admin.Announcement Routes
Route::resource('admin/announcement', AnnouncementController::class)->middleware('AdminAuth');

// Admin.Subject Routes
Route::resource('admin/subjects', SubjectController::class)->middleware('AdminAuth');

// Admin.Teacher Routes
Route::post('admin/teachers/status/{id}', [TeacherController::class, 'status'])->name('teachers.status')->middleware('AdminAuth');
Route::resource('admin/teachers', TeacherController::class)->middleware('AdminAuth');

// Admin.Asign Subject Routes
Route::resource('admin/assign_subject', AsignSubjectController::class)->middleware('AdminAuth');

// Admin.Asign teacher To CLass Routes
Route::resource('admin/assignTeacherToClass', AssignTeacherToClassController::class)->middleware('AdminAuth');
Route::get('admin/getSubjects/{id}', [AssignTeacherToClassController::class, 'getSubjects'])->name('getSubjects')->middleware('AdminAuth');



// Student.Login Routes
Route::get('student/login', [StudentAuthController::class, 'showLoginForm'])->middleware('guest')->name('showLoginForm');
Route::post('student/login', [StudentAuthController::class, 'login'])->middleware('guest')->name('student.login');
Route::get('student/dashboard', [StudentAuthController::class, 'dashboard'])->middleware('auth')->name('student.dashboard');
Route::get('student/classSchedule', [StudentAuthController::class, 'classSchedule'])->middleware('auth')->name('student.classSchedule');
Route::get('student/logout', [StudentAuthController::class, 'logout'])->middleware('auth')->name('student.logout');
Route::get('student/change_password', [StudentAuthController::class, 'changePassword'])->middleware('auth')->name('student.changePassword');
Route::post('student/change_password', [StudentAuthController::class, 'updatePassword'])->middleware('auth')->name('student.updatePassword');
Route::get('student/time_table', [StudentAuthController::class, 'timeTable'])->middleware('auth')->name('student.timeTable');



// Teacher.Login Routes
Route::get('teacher/login', [TeacherAuthController::class, 'showLoginForm'])->name('teacher.showLoginForm')->middleware('TeacherRedirect');
Route::post('teacher/login', [TeacherAuthController::class, 'login'])->name('teacher.login')->middleware('TeacherRedirect');
Route::get('teacher/dashboard', [TeacherAuthController::class, 'dashboard'])->name('teacher.dashboard')->middleware('TeacherAuth');
Route::get('teacher/teacherAllocation', [TeacherAuthController::class, 'teacherAllocation'])->name('teacher.teacherAllocation')->middleware('TeacherAuth');
Route::get('teacher/logout', [TeacherAuthController::class, 'logout'])->name('teacher.logout')->middleware('TeacherAuth');
Route::get('teacher/change_password', [TeacherAuthController::class, 'changePassword'])->middleware('TeacherAuth')->name('teacher.changePassword');
Route::Post('teacher/change_password', [TeacherAuthController::class, 'updatePassword'])->middleware('TeacherAuth')->name('teacher.updatePassword');
Route::get('teacher/timetable', [TeacherAuthController::class, 'timeTable'])->middleware('TeacherAuth')->name('teacher.timeTable');


//Time Table Management
Route::resource('admin/time_table', TimeTableController::class)->middleware('AdminAuth');
Route::get('admin/getSubjects/{id}', [TimeTableController::class, 'getSubjects'])->name('getSubjects')->middleware('AdminAuth');
