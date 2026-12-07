@extends('admin/layout')
@section('title')
Admin | TimeTable
@endsection
@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Add Time Table</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Time Table</li>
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
                                <h3 class="card-title">New time table</h3>
                                <div class="card-tools mt-1">
                                    <a href="{{ route('time_table.index') }}" class="small">All time tables &rarr;</a>
                                </div>
                            </div>


                            <form action="{{ route('time_table.store') }}" method="POST">
                                @csrf
                                <div class="card-body">

                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="class_id">Class</label>
                                            <select class="form-control @error('class_id') is-invalid @enderror"
                                                name="class_id" id="class_id">
                                                <option disabled selected value="">Select Class</option>
                                                @foreach ($classes as $class)
                                                    <option value="{{ $class->id }}">{{ $class->Class }}</option>
                                                @endforeach
                                            </select>
                                            @error('class_id')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="subject_id">Subject</label>
                                            <select class="form-control @error('subject_id') is-invalid @enderror"
                                                name="subject_id" id="subject_id">
                                                <option disabled selected value="">Select Subject</option>

                                            </select>
                                            @error('subject_id')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0 timetable-slots">
                                            <thead>
                                                <tr>
                                                    <th>Day</th>
                                                    <th>Starting Time</th>
                                                    <th>Ending Time</th>
                                                    <th>Room</th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($days as $index => $day)
                                                    <tr>
                                                        <td class="align-middle">
                                                            <input type="hidden" name="timetable[{{ $index }}][day_id]"
                                                                value="{{ $day->id }}">
                                                            {{ $day->day }}
                                                        </td>
                                                        <td><input type="time" class="form-control form-control-sm"
                                                                name="timetable[{{ $index }}][start_time]"
                                                                placeholder="Enter Slot Starting Time"></td>
                                                        <td><input type="time" class="form-control form-control-sm"
                                                                name="timetable[{{ $index }}][end_time]"
                                                                placeholder="Enter Slot Ending Time"></td>
                                                        <td><input type="text" class="form-control form-control-sm"
                                                                name="timetable[{{ $index }}][room]"
                                                                placeholder="Enter Room Name"></td>
                                                    </tr>
                                                @endforeach

                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="card-footer text-right">
                                    <a href="{{ route('time_table.index') }}"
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
@section('customJs')
    <script>
        $('#class_id').change(function() {
            var class_id = $(this).val();
            $.ajax({
                url: "{{ route('getSubjects', ['id' => ':id']) }}".replace(':id', class_id),
                type: 'get',

                dataType: 'json',
                success: function(response) {
                    $('#subject_id').html('<option value="" disabled selected>Select Subject</option>');

                    $.each(response, function(key, item) {
                        if (item.subject) {
                            $('#subject_id').append(
                                `<option value="${item.subject.id}" >${item.subject.subject}</option>`
                            )
                        }

                    })
                }

            })
        })
    </script>
@endsection
