@extends('admin/layout')
@section('title')
Admin | Student Update
@endsection
@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Update Student</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Students</li>
                            <li class="breadcrumb-item active">Update</li>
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
                                <h3 class="card-title">Edit student</h3>
                                <div class="card-tools mt-1">
                                    <a href="{{ route('students.index') }}" class="small">All students &rarr;</a>
                                </div>
                            </div>


                            <form action="{{ route('students.update', $data->id) }}" enctype="multipart/form-data"
                                method="POST">
                                @csrf
                                @method('PUT')
                                <div class="card-body">

                                    {{-- photo --}}
                                    <h6 class="font-weight-bold mb-3">Profile photo</h6>
                                    <div class="d-flex align-items-center flex-wrap">
                                        <img id="profile" class="img-thumbnail mr-3 mb-2"
                                            style="width: 110px; height: 110px; object-fit: cover;"
                                            src="{{ asset('/storage/' . $data->photo) }}" alt="updated Profile pic">
                                        <div class="form-group mb-2">
                                            <label for="photo">Update your profile picture</label>
                                            <input
                                                onchange="document.querySelector('#profile').src=window.URL.createObjectURL(this.files[0])"
                                                type="file" name="photo" id="photo"
                                                class="form-control-file @error('photo') is-invalid @enderror">
                                            @error('photo')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <hr>

                                    {{-- admission --}}
                                    <h6 class="font-weight-bold mb-3">Admission</h6>
                                    <div class="row">
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="class_id">Select Class</label>
                                            <select name="class_id" id="class_id"
                                                class="form-control @error('class_id') is-invalid @enderror">

                                                <option>Select Class</option>
                                                @foreach ($classes as $class)
                                                    <option value="{{ $class->id }}"
                                                        @if (old('class_id', $data->class_id) == $class->id) selected @endif>
                                                        {{ $class->Class }}</option>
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
                                                <option>Select Academic Year</option>
                                                @foreach ($academic_years as $academic_year)
                                                    <option value="{{ $academic_year->id }}"
                                                        @if (old('academic_year_id', $data->academic_year_id) == $academic_year->id) selected @endif>
                                                        {{ $academic_year->Academic_Year }}</option>
                                                @endforeach
                                            </select>
                                            @error('academic_year_id')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="admission_date">Admission Date</label>
                                            <input value="{{ old('admission_date', $data->admission_date) }}"
                                                type="date" name="admission_date" id="admission_date"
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
                                            <input value="{{ old('student_name', $data->student_name) }}" type="text"
                                                name="student_name" id="student_name"
                                                class="form-control @error('student_name') is-invalid @enderror"
                                                placeholder="Enter Student Name">
                                            @error('student_name')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="roll_no">Roll No</label>
                                            <input value="{{ old('roll_no', $data->roll_no) }}" type="text"
                                                name="roll_no" id="roll_no"
                                                class="form-control @error('roll_no') is-invalid @enderror"
                                                placeholder="Enter Roll No">
                                            @error('roll_no')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="gender">Gender</label>
                                            <select class="form-control @error('gender') is-invalid @enderror"
                                                name="gender" id="gender">
                                                <option value="">Select your gender</option>
                                                <option @if (old('gender', $data->gender) == 'male') selected @endif value="male">
                                                    Male</option>
                                                <option @if (old('gender', $data->gender) == 'female') selected @endif value="female">
                                                    Female</option>

                                            </select>
                                            @error('gender')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="date_of_birth">Date of Birth</label>
                                            <input value="{{ old('date_of_birth', $data->date_of_birth) }}" type="date"
                                                name="date_of_birth" id="date_of_birth"
                                                class="form-control @error('date_of_birth') is-invalid @enderror"
                                                placeholder="Enter your date of birth">
                                            @error('date_of_birth')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="b_form_no">B-Form Number</label>
                                            <input value="{{ old('b_form_no', $data->father_cnic) }}" type="text"
                                                name="b_form_no" id="b_form_no"
                                                class="form-control @error('b_form_no') is-invalid @enderror"
                                                placeholder="Enter your B-Form No">
                                            @error('b_form_no')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <hr>

                                    {{-- parent --}}
                                    <h6 class="font-weight-bold mb-3">Parent</h6>
                                    <div class="row">
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="father_name">Father Name</label>
                                            <input value="{{ old('father_name', $data->father_name) }}" type="text"
                                                name="father_name" id="father_name"
                                                class="form-control @error('father_name') is-invalid @enderror"
                                                placeholder="Enter your father name">
                                            @error('father_name')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="parent_phone">Father Phone</label>
                                            <input value="{{ old('parent_phone', $data->parent_phone) }}" type="text"
                                                name="parent_phone" id="parent_phone"
                                                class="form-control @error('parent_phone') is-invalid @enderror"
                                                placeholder="Enter your father phone no">
                                            @error('parent_phone')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="father_cnic">Father CNIC</label>
                                            <input value="{{ old('father_cnic', $data->father_cnic) }}" type="text"
                                                name="father_cnic" id="father_cnic"
                                                class="form-control @error('father_cnic') is-invalid @enderror"
                                                placeholder="Enter your father CNIC no">
                                            @error('father_cnic')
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
                                            <input value="{{ old('address', $data->address) }}" type="text"
                                                name="address" id="address"
                                                class="form-control @error('address') is-invalid @enderror"
                                                placeholder="Enter address">
                                            @error('address')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="phone">Phone</label>
                                            <input value="{{ old('phone', $data->phone) }}" type="text"
                                                name="phone" id="phone"
                                                class="form-control @error('phone') is-invalid @enderror"
                                                placeholder="student phone number">
                                            @error('phone')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="email">Email</label>
                                            <input value="{{ old('email', $data->email) }}" type="email"
                                                name="email" id="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                placeholder="Enter your Email Address">
                                            @error('email')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4 mb-0">
                                            <label for="password">Update Password</label>
                                            <input type="password" name="password" id="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                placeholder="Update your existing Password">
                                            @error('password')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>

                                <div class="card-footer text-right">
                                    <a href="{{ route('students.index') }}"
                                        class="btn btn-outline-secondary mr-2">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Update Student Details</button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection
