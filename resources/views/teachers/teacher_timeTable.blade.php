@extends('teachers/teacher_layout')

@section('title')
Teacher | Time Table
@endsection

@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>My Time Table</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">My Time Table</li>
                        </ol>
                    </div>
                </div>
            </div>


        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">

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


                        @forelse ($data as $day => $dayItems)
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">{{ $day }}</h3>
                                </div>

                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0 timetable-table">
                                            <thead>
                                                <tr>
                                                    <th class="pl-4">Class</th>
                                                    <th class="pl-4">Subject</th>
                                                    <th>Start Time</th>
                                                    <th>End Time</th>
                                                    <th>Room</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($dayItems as $datum)
                                                    <tr>
                                                        <td class="pl-4">{{ $datum->class->Class }}</td>
                                                        <td class="pl-4">{{ $datum->subject->subject }}</td>
                                                        <td>{{ date('h:i A', strtotime($datum->start_time)) }}</td>
                                                        <td>{{ date('h:i A', strtotime($datum->end_time)) }}</td>
                                                        <td>{{ $datum->room }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="card">
                                <div class="card-body text-center text-muted py-4">
                                    No time table has been set for your class yet.
                                </div>
                            </div>
                        @endforelse

                    </div>
                </div>
            </div>
        </section>

    </div>
@endsection