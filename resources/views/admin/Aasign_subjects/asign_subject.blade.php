@extends('admin/layout')
@section('title')
Admin | Assign Subject
@endsection
@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Assign Subjects</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Assign Subjects</li>
                            <li class="breadcrumb-item active">Assign</li>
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
                                <h3 class="card-title">Assign subjects to class</h3>
                                <div class="card-tools mt-1">
                                    <a href="{{ route('assign_subject.index') }}" class="small">Assigned subjects
                                        &rarr;</a>
                                </div>
                            </div>


                            <form action="{{ route('assign_subject.store') }}" method="POST">
                                @csrf
                                <div class="card-body">

                                    <div class="form-group">
                                        <label for="class_id">Select Class</label>
                                        <select name="class_id" id="class_id"
                                            class="form-control @error('class_id') is-invalid @enderror">
                                            <option disabled selected>Select Class</option>
                                            @foreach ($classes as $class)
                                                <option value="{{ $class->id }}"
                                                    @if (old('class_id') == $class->id) selected @endif>{{ $class->Class }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('class_id')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-0">
                                        <label class="d-block">Subjects</label>
                                        <div class="row">
                                            @foreach ($subjects as $subject)
                                                <div class="col-sm-6 col-md-4">
                                                    <div class="custom-control custom-checkbox mb-2">
                                                        <input type="checkbox" class="custom-control-input"
                                                            name="subject_id[]" value="{{ $subject->id }}"
                                                            id="sub_{{ $subject->id }}">
                                                        <label class="custom-control-label"
                                                            for="sub_{{ $subject->id }}">{{ $subject->subject }}</label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        @error('subject_id')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>
                                <div class="card-footer text-right">
                                    <a href="{{ route('assign_subject.index') }}"
                                        class="btn btn-outline-secondary mr-2">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Assign Subjects</button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection
