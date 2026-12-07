@extends('admin/layout')
@section('title')
Admin | Teacher Update
@endsection
@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Update Teacher</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Teachers</li>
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
                                <h3 class="card-title">Edit teacher</h3>
                                <div class="card-tools mt-1">
                                    <a href="{{ route('teachers.index') }}" class="small">All teachers &rarr;</a>
                                </div>
                            </div>


                            <form action="{{ route('teachers.update', $data->id) }}" enctype="multipart/form-data"
                                method="POST">
                                @csrf
                                @method('PUT')
                                <div class="card-body">

                                    {{-- photo and cv --}}
                                    <h6 class="font-weight-bold mb-3">Photo and CV</h6>
                                    <div class="d-flex align-items-center flex-wrap">
                                        <img id="profile" class="img-thumbnail mr-3 mb-2"
                                            style="width: 110px; height: 110px; object-fit: cover;"
                                            src="{{ asset('/storage/' . $data->photo) }}" alt="updated Profile pic">
                                        <div class="form-group mb-2 mr-4">
                                            <label for="photo">Update Teacher's profile picture</label>
                                            <input
                                                onchange="document.querySelector('#profile').src=window.URL.createObjectURL(this.files[0])"
                                                type="file" name="photo" id="photo"
                                                class="form-control-file @error('photo') is-invalid @enderror">
                                            @error('photo')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group mb-2 mr-3">
                                            <label for="cv_file">Update Teacher's CV</label>
                                            <input
                                                onchange="document.querySelector('#cv').href=window.URL.createObjectURL(this.files[0])"
                                                type="file" name="cv" id="cv_file"
                                                class="form-control-file @error('cv') is-invalid @enderror">
                                            @error('cv')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-2">
                                            <a id="cv" href="{{ asset('/storage/' . $data->cv) }}" target="_blank"
                                                class="btn btn-sm btn-outline-success">View CV</a>
                                        </div>
                                    </div>

                                    <hr>

                                    {{-- personal --}}
                                    <h6 class="font-weight-bold mb-3">Personal</h6>
                                    <div class="row">
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="name">Teacher Name</label>
                                            <input value="{{ old('name', $data->name) }}" type="text"
                                                name="name" id="name"
                                                class="form-control @error('name') is-invalid @enderror"
                                                placeholder="Update Teacher's Name">
                                            @error('name')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="gender">Gender</label>
                                            <select class="form-control @error('gender') is-invalid @enderror"
                                                name="gender" id="gender">
                                                <option disabled value="">Select Gender</option>
                                                <option value="male"
                                                    @if (old('gender', $data->gender) == 'male') selected @endif>
                                                    Male</option>
                                                <option value="female"
                                                    @if (old('gender', $data->gender) == 'female') selected @endif>
                                                    Female</option>
                                            </select>
                                            @error('gender')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="cnic">CNIC</label>
                                            <input value="{{ old('cnic', $data->cnic) }}" type="text"
                                                name="cnic" id="cnic"
                                                class="form-control @error('cnic') is-invalid @enderror"
                                                placeholder="Enter CNIC Number">
                                            @error('cnic')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="date_of_birth">Date Of Birth</label>
                                            <input value="{{ old('date_of_birth', $data->date_of_birth) }}"
                                                type="date" name="date_of_birth" id="date_of_birth"
                                                class="form-control @error('date_of_birth') is-invalid @enderror"
                                                placeholder="Update Date Of Birth">
                                            @error('date_of_birth')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="phone">Phone</label>
                                            <input value="{{ old('phone', $data->phone) }}" type="tel"
                                                name="phone" id="phone"
                                                class="form-control @error('phone') is-invalid @enderror"
                                                placeholder="Update Teacher's Phone Number">
                                            @error('phone')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="Address">Address</label>
                                            <input value="{{ old('Address', $data->Address) }}" type="text"
                                                name="Address" id="Address"
                                                class="form-control @error('Address') is-invalid @enderror"
                                                placeholder="Enter Teacher's Address">
                                            @error('Address')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <hr>

                                    {{-- login --}}
                                    <h6 class="font-weight-bold mb-3">Login</h6>
                                    <div class="row">
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="email">Email</label>
                                            <input value="{{ old('email', $data->email) }}" type="email"
                                                name="email" id="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                placeholder="Update Email">
                                            @error('email')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="password">Password</label>
                                            <input class="form-control @error('password') is-invalid @enderror"
                                                type="password" name="password" id="password"
                                                placeholder="Update Password">
                                            @error('password')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <hr>

                                    {{-- professional --}}
                                    <h6 class="font-weight-bold mb-3">Professional</h6>
                                    <div class="row">
                                        <div class="form-group col-md-6 col-lg-4 mb-0">
                                            <label for="qualification">Qualification</label>
                                            <input value="{{ old('qualification', $data->qualification) }}"
                                                type="text" name="qualification" id="qualification"
                                                class="form-control @error('qualification') is-invalid @enderror"
                                                placeholder="Update teacher's Qualification">
                                            @error('qualification')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4 mb-0">
                                            <label for="specialization">Specialization</label>
                                            <input value="{{ old('specialization', $data->specialization) }}"
                                                type="text" name="specialization" id="specialization"
                                                class="form-control @error('specialization') is-invalid @enderror"
                                                placeholder="Update Teacher's Specialization">
                                            @error('specialization')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4 mb-0">
                                            <label for="experience">Experience</label>
                                            <input value="{{ old('experience', $data->experience) }}"
                                                type="text" name="experience" id="experience"
                                                class="form-control @error('experience') is-invalid @enderror"
                                                placeholder="Update Teacher's Experience">
                                            @error('experience')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>

                                <div class="card-footer text-right">
                                    <a href="{{ route('teachers.index') }}"
                                        class="btn btn-outline-secondary mr-2">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Update Teacher Details</button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection
