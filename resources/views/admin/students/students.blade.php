@extends('admin/layout')
@section('title')
Admin | Student
@endsection
@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Add Student</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Students</li>
                            <li class="breadcrumb-item active">Add</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row justify-content-center">

                    <div class="col-lg-12">

                        @if (session('success'))
                            <div class="alert alert-success d-flex align-items-center justify-content-between"
                                role="alert">
                                <span>{{ session('success') }}</span>
                                <button type="button" class="close" aria-label="Close"
                                    onclick="this.closest('.alert').remove()">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">New student</h3>
                                <div class="card-tools mt-1">
                                    <a href="{{ route('students.index') }}" class="small">All students &rarr;</a>
                                </div>
                            </div>


                            <form action="{{ route('students.store') }}" enctype="multipart/form-data" method="POST">
                                @csrf
                                <div class="card-body">

                                    {{-- admission --}}
                                    <h6 class="font-weight-bold mb-3">Admission</h6>
                                    <div class="row">
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="class_id">Select Class</label>
                                            <select name="class_id" id="class_id"
                                                class="form-control @error('class_id') is-invalid @enderror">
                                                <option disabled selected>Select Class</option>
                                                @foreach ($classes as $class)
                                                    <option value="{{ $class->id }}"
                                                        @if (old('class_id') == $class->id) selected @endif>
                                                        {{ $class->Class }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('class_id')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="academic_year_id">Select Academic Year</label>
                                            <select name="academic_year_id" id="academic_year_id"
                                                class="form-control @error('academic_year_id') is-invalid @enderror">
                                                <option disabled selected>Select Academic Year</option>
                                                @foreach ($academic_years as $academic_year)
                                                    <option value="{{ $academic_year->id }}"
                                                        @if (old('academic_year_id') == $academic_year->id) selected @endif>
                                                        {{ $academic_year->Academic_Year }}</option>
                                                @endforeach
                                            </select>
                                            @error('academic_year_id')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="admission_date">Admission Date</label>
                                            <input type="date" name="admission_date" id="admission_date"
                                                value="{{ old('admission_date') }}"
                                                class="form-control @error('admission_date') is-invalid @enderror"
                                                placeholder="Admission Date">
                                            @error('admission_date')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <hr>

                                    {{-- student --}}
                                    <h6 class="font-weight-bold mb-3">Student</h6>
                                    <div class="row">
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="student_name">Student Name</label>
                                            <input type="text" name="student_name" id="student_name"
                                                value="{{ old('student_name') }}"
                                                class="form-control @error('student_name') is-invalid @enderror"
                                                placeholder="Enter Student Name">
                                            @error('student_name')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="gender">Gender</label>
                                            <select class="form-control" name="gender" id="gender">
                                                <option  disabled value="">Select your gender</option>
                                                <option value="male" @if (old('gender') == 'male') selected @endif>
                                                    Male
                                                </option>
                                                <option value="female" @if (old('gender') == 'female') selected @endif>
                                                    Female
                                                </option>

                                            </select>
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="date_of_birth">Date of Birth</label>
                                            <input type="date" name="date_of_birth" id="date_of_birth"
                                                value="{{ old('date_of_birth') }}" class="form-control"
                                                placeholder="Enter your date of birth">
                                        </div>
                                    </div>

                                    <hr>

                                    {{-- parent --}}
                                    <h6 class="font-weight-bold mb-3">Parent</h6>
                                    <div class="row">
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="father_name">Father Name</label>
                                            <input type="text" name="father_name" id="father_name"
                                                value="{{ old('father_name') }}"
                                                class="form-control @error('father_name') is-invalid @enderror"
                                                placeholder="Enter your father name">
                                            @error('father_name')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="parent_phone">Father Phone</label>
                                            <input type="text" name="parent_phone" id="parent_phone"
                                                value="{{ old('parent_phone') }}"
                                                class="form-control @error('parent_phone') is-invalid @enderror"
                                                placeholder="Enter your father phone no">
                                            @error('parent_phone')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <hr>

                                    {{-- contact and login --}}
                                    <h6 class="font-weight-bold mb-3">Contact and login</h6>
                                    <div class="row">
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="address">Address</label>
                                            <input type="text" name="address" id="address"
                                                value="{{ old('address') }}" class="form-control"
                                                placeholder="Enter address">
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="phone">Phone</label>
                                            <input type="text" name="phone" id="phone"
                                                value="{{ old('phone') }}" class="form-control"
                                                placeholder="student phone number">
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="email">Email</label>
                                            <input type="email" name="email" id="email"
                                                value="{{ old('email') }}" class="form-control"
                                                placeholder="Enter your Email Address">
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4 mb-0">
                                            <label for="password">Create Password</label>
                                            <input type="password" name="password" id="password" class="form-control"
                                                placeholder="Create your Password">
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4 mb-0">
                                            <label for="photo">Profile photo</label>
                                            <input type="file" accept="image/*" name="photo" id="photo"
                                                class="form-control-file">
                                        </div>
                                    </div>

                                </div>

                                <div class="card-footer text-right">
                                    <a href="{{ route('students.index') }}"
                                        class="btn btn-outline-secondary mr-2">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Add Student Details</button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection
