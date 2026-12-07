@extends('admin/layout')
@section('title')
Admin | Assign Subject Update
@endsection
@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Update Assigned Subject</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Assigned Subjects</li>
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
                                <h3 class="card-title">Edit assigned subject</h3>
                                <div class="card-tools mt-1">
                                    <a href="{{ route('assign_subject.index') }}" class="small">Assigned subjects
                                        &rarr;</a>
                                </div>
                            </div>


                            <form action="{{ route('assign_subject.update', $data->id) }}" method="POST">
                                @method('PUT')
                                @csrf
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="class_id">Class</label>

                                        <select class="form-control" name="class_id" id="class_id">
                                            <option disabled value="">Select Class</option>
                                            @foreach ($classes as $class)
                                                <option @if ($data->class->Class == $class->Class) selected @endif
                                                    value="{{ $class->id }}">{{ $class->Class }}</option>
                                            @endforeach
                                        </select>
                                        @error('class_id')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-0">
                                        <label for="subject_id">Subject</label>
                                        <select name="subject_id" id="subject_id"
                                            class="form-control @error('subject_id') is-invalid @enderror">
                                            <option disabled>Select Subject</option>
                                            @foreach ($subjects as $subject)
                                                <option @if ($data->subject->subject == $subject->subject) selected @endif
                                                    value="{{ $subject->id }}">{{ $subject->subject }}</option>
                                            @endforeach

                                        </select>

                                        @error('type')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="card-footer text-right">
                                    <a href="{{ route('assign_subject.index') }}"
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
