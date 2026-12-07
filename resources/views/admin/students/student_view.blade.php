@extends('admin/layout')
@section('title')
Admin | Student View
@endsection

@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>{{ $data->student_name }}</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('students.index') }}">Students</a></li>
                            <li class="breadcrumb-item active">Student</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                @if (session('success'))
                    <div class="alert alert-success d-flex align-items-center justify-content-between" role="alert">
                        <span>{{ session('success') }}</span>
                        <button type="button" class="close" aria-label="Close" onclick="this.closest('.alert').remove()">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="row">

                    {{-- basic info --}}
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Student basic info</h3>
                            </div>
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <img class="img-thumbnail" style="width: 180px; height: 180px; object-fit: cover;"
                                        src="{{ asset('/storage/' . $data->photo) }}" alt="Student Picture">
                                    <h5 class="mt-3 mb-0">{{ $data->student_name }}</h5>
                                </div>

                                <dl class="row mb-0">
                                    <dt class="col-5 text-muted font-weight-normal">Roll No</dt>
                                    <dd class="col-7 text-break">{{ $data->roll_no ?: '—' }}</dd>
                                    <dt class="col-5 text-muted font-weight-normal">Email</dt>
                                    <dd class="col-7 text-break">{{ $data->email ?: '—' }}</dd>

                                    <dt class="col-5 text-muted font-weight-normal">Admission Date</dt>
                                    <dd class="col-7">{{ optional($data->created_at)->format('d M Y') }}</dd>

                                    <dt class="col-5 text-muted font-weight-normal">Class</dt>
                                    <dd class="col-7">{{ $data->class->Class }}</dd>

                                    <dt class="col-5 text-muted font-weight-normal">Academic Year</dt>
                                    <dd class="col-7 mb-0">{{ $data->academicYear->Academic_Year }}</dd>
                                </dl>
                            </div>
                            <div class="card-footer">
                                <a href="{{ route('students.edit', $data->id) }}"
                                    class="btn btn-sm btn-outline-primary mr-1">Edit student</a>
                                <a href="{{ route('student.feedetails', $data->id) }}"
                                    class="btn btn-sm btn-outline-success">Collect fee</a>
                            </div>
                        </div>
                    </div>

                    {{-- personal and parent info --}}
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Personal info</h3>
                            </div>
                            <div class="card-body">
                                <dl class="row mb-0">
                                    <dt class="col-sm-4 text-muted font-weight-normal">Gender</dt>
                                    <dd class="col-sm-8">{{ ucfirst($data->gender) ?: '—' }}</dd>

                                    <dt class="col-sm-4 text-muted font-weight-normal">Phone</dt>
                                    <dd class="col-sm-8">{{ $data->phone ?: '—' }}</dd>

                                    <dt class="col-sm-4 text-muted font-weight-normal">Date of Birth</dt>
                                    <dd class="col-sm-8">{{ $data->date_of_birth ?: '—' }}</dd>

                                    <dt class="col-sm-4 text-muted font-weight-normal">B-Form Number</dt>
                                    <dd class="col-sm-8">{{ $data->b_form_no ?: '—' }}</dd>

                                    <dt class="col-sm-4 text-muted font-weight-normal">Address</dt>
                                    <dd class="col-sm-8 mb-0">{{ $data->address ?: '—' }}</dd>
                                </dl>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Parents info</h3>
                            </div>
                            <div class="card-body">
                                <dl class="row mb-0">
                                    <dt class="col-sm-4 text-muted font-weight-normal">Father name</dt>
                                    <dd class="col-sm-8">{{ $data->father_name ?: '—' }}</dd>

                                    <dt class="col-sm-4 text-muted font-weight-normal">Father CNIC</dt>
                                    <dd class="col-sm-8">{{ $data->father_cnic ?: '—' }}</dd>

                                    <dt class="col-sm-4 text-muted font-weight-normal">Phone</dt>
                                    <dd class="col-sm-8 mb-0">{{ $data->parent_phone ?: '—' }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>

    </div>
@endsection
