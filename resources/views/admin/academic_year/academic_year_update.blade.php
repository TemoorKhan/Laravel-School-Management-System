@extends('admin/layout')
@section('title')
Admin | Academic Year Update
@endsection
@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Update Academic Year</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Academic Year</li>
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

                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Edit academic year</h3>
                                <div class="card-tools mt-1">
                                    <a href="{{ route('academicYear.index') }}" class="small">All years &rarr;</a>
                                </div>
                            </div>


                            <form action="{{ route('academicYear.update', $data->id) }}" method="POST">
                                @method('PUT')
                                @csrf
                                <div class="card-body">
                                    <div class="form-group mb-0">
                                        <label for="Academic_Year">Academic Year</label>

                                        <input type="text" id="Academic_Year" value="{{ old('Academic_Year', $data->Academic_Year) }}"
                                            name="Academic_Year"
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
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection