@extends('admin/layout')
@section('title')
Admin | Teacher
@endsection
@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Add Teacher</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Teachers</li>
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
                                <h3 class="card-title">New teacher</h3>
                                <div class="card-tools mt-1">
                                    <a href="{{ route('teachers.index') }}" class="small">All teachers &rarr;</a>
                                </div>
                            </div>


                            <form action="{{ route('teachers.store') }}" enctype="multipart/form-data" method="POST">
                                @csrf
                                <div class="card-body">

                                    {{-- personal --}}
                                    <h6 class="font-weight-bold mb-3">Personal</h6>
                                    <div class="row">
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="name">Name</label>
                                            <input type="text" name="name" id="name"
                                                value="{{ old('name') }}"
                                                class="form-control @error('name') is-invalid @enderror"
                                                placeholder="Enter Teacher Name">
                                            @error('name')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="gender">Gender</label>
                                            <select class="form-control @error('gender') is-invalid @enderror"
                                                name="gender" id="gender">

                                                <option disabled  value="">Select Gender</option>
                                                <option value="male" @if (old('gender') == 'male') selected @endif>Male
                                                </option>
                                                <option value="female" @if (old('gender') == 'female') selected @endif>Female
                                                </option>
                                            </select>
                                            @error('gender')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="phone">Phone</label>
                                            <input type="tel" name="phone" id="phone"
                                                value="{{ old('phone') }}"
                                                class="form-control @error('phone') is-invalid @enderror"
                                                placeholder="Enter Teacher's phone Number">
                                            @error('phone')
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
                                            <input type="text" name="email" id="email"
                                                value="{{ old('email') }}"
                                                class="form-control @error('email') is-invalid @enderror"
                                                placeholder="Enter Teacher Email">
                                            @error('email')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="password">Password</label>
                                            <input class="form-control @error('password') is-invalid @enderror"
                                                type="password" name="password" placeholder="Create a Password"
                                                id="password">
                                            @error('password')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <hr>

                                    {{-- professional --}}
                                    <h6 class="font-weight-bold mb-3">Professional</h6>
                                    <div class="row">
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="qualification">Qualification</label>
                                            <input type="text" name="qualification" id="qualification"
                                                value="{{ old('qualification') }}"
                                                class="form-control @error('qualification') is-invalid @enderror"
                                                placeholder="Enter Teacher's Qualification">
                                            @error('qualification')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="specialization">Specialization</label>
                                            <input type="text" name="specialization" id="specialization"
                                                value="{{ old('specialization') }}" class="form-control"
                                                placeholder="Enter Teacher's Specialization">
                                        </div>
                                    </div>

                                    <hr>

                                    {{-- documents --}}
                                    <h6 class="font-weight-bold mb-3">Documents</h6>
                                    <div class="row">
                                        <div class="form-group col-md-6 col-lg-4 mb-0">
                                            <label for="photo">Profile photo</label>
                                            <input type="file" accept="image/*" name="photo" id="photo"
                                                class="form-control-file">
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4 mb-0">
                                            <label for="cv">CV / Resume</label>
                                            <input type="file" name="cv" id="cv" class="form-control-file">
                                        </div>
                                    </div>

                                </div>

                                <div class="card-footer text-right">
                                    <a href="{{ route('teachers.index') }}"
                                        class="btn btn-outline-secondary mr-2">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Add Teacher Details</button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection
