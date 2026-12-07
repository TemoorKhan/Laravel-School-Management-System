@extends('admin/layout')
@section('title')
Admin | Teacher Allocation Update
@endsection
@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Update Assigned Teacher</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Assigned Teachers</li>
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
                                <h3 class="card-title">Edit assigned teacher</h3>
                                <div class="card-tools mt-1">
                                    <a href="{{ route('assignTeacherToClass.index') }}" class="small">Assigned teachers
                                        &rarr;</a>
                                </div>
                            </div>


                            <form action="{{ route('assignTeacherToClass.update', $data->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="card-body">

                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="class_id">Select Class</label>
                                            <select class="form-control @error('class_id') is-invalid @enderror"
                                                name="class_id" id="class_id">
                                                <option value="" disabled selected>Select Class</option>
                                                @foreach ($classes as $class)
                                                    <option @if ($data->class_id == $class->id) selected @endif
                                                        value="{{ $class->id }}">{{ $class->Class }}</option>
                                                @endforeach
                                            </select>
                                            @error('class_id')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="subject_id">Select Subject</label>
                                            <select class="form-control @error('subject_id') is-invalid @enderror"
                                                name="subject_id" id="subject_id">
                                                <option value="" disabled selected>Select Subject</option>

                                                @foreach ($subjects as $item)
                                                    <option @if ($data->subject_id == $item->subject->id) selected @endif
                                                        value="{{ $item->subject->id }}">
                                                        {{ $item->subject->subject }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('subject_id')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group mb-0">
                                        <label for="teacher">Select Teacher</label>
                                        <select class="form-control @error('teacher') is-invalid @enderror" name="teacher"
                                            id="teacher">
                                            <option value="" disabled selected>Select Teacher</option>
                                            @foreach ($teachers as $teacher)
                                                <option @if ($data->teacher == $teacher->id) selected @endif
                                                    value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('teacher')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>

                                <div class="card-footer text-right">
                                    <a href="{{ route('assignTeacherToClass.index') }}"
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
@section('customJs')
    <script>
        $('#class_id').change(function() {
            var class_id = $(this).val();
            $.ajax({
                url: "{{ route('getSubjects', ['id' => ':id']) }}".replace(':id', class_id),
                type: 'get',

                dataType: 'json',
                success: function(response) {

                    $('#subject_id').html(
                        '<option value="" disabled selected >Select Subject</option>');

                    $.each(response, function(key, item) {
                        if (item.subject) {
                            $('#subject_id').append(
                                `<option value="${item.subject.id}" >${item.subject.subject}</option>`
                            )
                        }

                    })
                }

            })
        });
    </script>
@endsection
