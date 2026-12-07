@extends('admin/layout')
@section('title')
Admin | Academic Year
@endsection
@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Add Academic Year</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Academic Year</li>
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
                                <h3 class="card-title">New academic year</h3>
                                <div class="card-tools"> <a href="{{ route('academicYear.index') }}" class="small">All
                                        years &rarr;</a></div>

                            </div>

                            <form action="{{ route('academicYear.store') }}" method="POST">
                                @csrf
                                <div class="card-body">
                                    <div class="form-group mb-0">
                                        <label for="Academic_Year">Academic Year</label>
                                        <input type="text" id="Academic_Year" name="Academic_Year"
                                            class="form-control @error('Academic_Year') is-invalid @enderror"
                                            placeholder="2026-2027">
                                        @error('Academic_Year')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                        <small class="form-text text-muted">Use the format 2026-2027</small>
                                    </div>
                                </div>

                                <div class="card-footer text-right">
                                    <a href="{{ route('academicYear.index') }}"
                                        class="btn btn-outline-secondary mr-2">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection
