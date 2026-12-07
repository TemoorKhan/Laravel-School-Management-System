@extends('admin/layout')
@section('title')
Admin | Dashboard
@endsection
@section('content')
    <div class="content-wrapper">

        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Dashboard</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>


        <section class="content">
            <div class="container-fluid">

                {{-- numbers --}}
                <div class="row">
                    <div class="col-lg-3 col-6">

                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>{{ $students }}</h3>
                                <p>Total Students</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <a href="{{ route('students.index') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">

                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>{{ $teachers }}</h3>
                                <p>Total Teachers</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <a href="{{ route('teachers.index') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">

                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>{{ $classes }}</h3>
                                <p>Total Classes</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-school"></i>
                            </div>
                            <a href="{{ route('classes.index') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">

                        <div class="small-box bg-danger">
                            <div class="inner">
                            <h3>Rs. {{ number_format((float) $feeCollected) }}</h3>
                                <p>Fee Collected this Month</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <a href="{{ route('students.index') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                </div>


                {{-- recent payments --}}
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Recent payments</h3>
                            </div>

                            <div class="card-body table-responsive p-0">
                                <table class="table table-hover text-nowrap mb-0">
                                    <thead>
                                        <tr>
                                            <th>Student</th>
                                            <th>Month</th>
                                            <th>Amount</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($recentPayments as $recentPayment)
                                            <tr>
                                                <td>{{ $recentPayment->student->student_name }}</td>
                                                <td>{{ ucfirst($recentPayment->month) }}</td>
                                                <td>{{ number_format((float) $recentPayment->paid_amount) }}</td>

                                                <td>{{ $recentPayment->payment_date?->format('d-m-Y') ?? '-' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-3">No payments yet.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>


                {{-- quick actions --}}
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Quick actions</h3>
                            </div>

                            <div class="card-body">
                                <div class="row text-center justify-content-center">

                                    <div class="col-6 col-md-4 mb-2">
                                        <a href="{{ route('students.create') }}"
                                            class="btn btn-outline-primary btn-block py-3">
                                            <i class="fas fa-user-plus d-block mb-1"></i>
                                            Add Student
                                        </a>
                                    </div>

                                    <div class="col-6 col-md-4 mb-2">
                                        <a href="{{ route('announcement.create') }}"
                                            class="btn btn-outline-warning btn-block py-3">
                                            <i class="fas fa-bullhorn d-block mb-1"></i>
                                            Add Announcement
                                        </a>
                                    </div>

                                    <div class="col-6 col-md-4 mb-2">
                                        <a href="{{ route('time_table.index') }}"
                                            class="btn btn-outline-danger btn-block py-3">
                                            <i class="fas fa-calendar-alt d-block mb-1"></i>
                                            Time Table
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                {{-- latest announcements --}}
                <div class="row">
                    <div class="col-12">
                        <div class="card">

                            <div class="card-header">
                                <h3 class="card-title">Latest announcements</h3>
                            </div>

                            <div class="card-body p-0">
                                <ul class="list-group list-group-flush">
                                    @forelse ($annoucements as $annoucement)
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div class="mr-3 me-3">
                                                <span>{{ $annoucement->announcement }}</span>
                                                @if ($annoucement->type == 'teachers')
                                                    <span class="badge badge-success ml-2 ms-2">Teachers</span>
                                                @elseif ($annoucement->type == 'students')
                                                    <span class="badge badge-info ml-2 ms-2">Students</span>
                                                @else
                                                    <span class="badge badge-secondary ml-2 ms-2">All</span>
                                                @endif
                                            </div>

                                            <small class="text-muted text-nowrap">
                                                {{ $annoucement->created_at?->format('d-m-Y') }}
                                            </small>
                                        </li>
                                    @empty
                                        <li class="list-group-item text-center text-muted py-3">
                                            No announcements available.
                                        </li>
                                    @endforelse
                                </ul>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </section>

    </div>
@endsection
