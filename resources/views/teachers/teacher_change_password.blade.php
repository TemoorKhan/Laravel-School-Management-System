@extends('teachers/teacher_layout')
@section('title')
Teacher | Change Password
@endsection
@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Change Password</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Change Password</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row justify-content-center">

                    <div class="col-lg-12">

                        @if (session('error'))
                            <div class="alert alert-danger d-flex align-items-center justify-content-between"
                                role="alert">
                                <span>{{ session('error') }}</span>
                                <button type="button" class="close" aria-label="Close"
                                    onclick="this.closest('.alert').remove()">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Change your password</h3>
                            </div>


                            <form action="{{ route('teacher.changePassword') }}" method="POST">
                                @csrf
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="old_password">Old Password</label>

                                        <input type="password" name="old_password" id="old_password"
                                            class="form-control @error('old_password') is-invalid @enderror"
                                            placeholder="Enter your Existing Password">
                                        @error('old_password')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="new_password">New Password</label>

                                        <input type="password" name="new_password" id="new_password"
                                            class="form-control @error('new_password') is-invalid @enderror"
                                            placeholder="Enter New Password">
                                        @error('new_password')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-0">
                                        <label for="password_confirmation">Confirm Your Password</label>

                                        <input type="password" name="password_confirmation" id="password_confirmation"
                                            class="form-control @error('password_confirmation') is-invalid @enderror"
                                            placeholder="Confirm your Password">
                                        @error('password_confirmation')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="card-footer text-right">
                                    <a href="{{ route('teacher.dashboard') }}"
                                        class="btn btn-outline-secondary mr-2">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Update Password</button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection