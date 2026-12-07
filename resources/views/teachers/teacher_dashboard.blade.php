@extends('teachers.teacher_layout')
@section('title')
Teacher | Dashboard
@endsection
@section('customCss')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
@endsection

@section('content')
    <div class="content-wrapper">

        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">

                        <h1 class="m-0">{{ Auth::guard('teacher')->User()->name }}'s Dashboard</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>


        <section class="content">
            <div class="container-fluid">

                @if (session('success'))
                    <div class="alert alert-success d-flex align-items-center justify-content-between" role="alert">
                        <span>{{ session('success') }}</span>
                        <button type="button" class="close" aria-label="Close" onclick="this.closest('.alert').remove()">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif


                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="mb-1"><i class="fas fa-chalkboard-teacher mr-2 text-muted"></i>Teacher
                                    Allocation</h5>
                                <p class="text-muted mb-3">See the classes and subjects assigned to u</p>
                                <a href="{{ route('teacher.teacherAllocation') }}"
                                    class="btn btn-sm btn-outline-primary">Open allocation</a>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="mb-1"><i class="fas fa-calendar-alt mr-2 text-muted"></i>My Time Table</h5>
                                <p class="text-muted mb-3">See your teaching lessons day by day.</p>
                                <a href="{{ route('teacher.timeTable') }}" class="btn btn-sm btn-outline-primary">Open
                                    time table</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="mb-1"><i class="fas fa-key mr-2 text-muted"></i>Change Password</h5>
                                <p class="text-muted mb-3">Update your account password.</p>
                                <a href="{{ route('teacher.updatePassword') }}"
                                    class="btn btn-sm btn-outline-primary">Change password</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Announcements</h3>
                            </div>
                            <div class="card-body p-0">
                                <ul class="list-group list-group-flush">
                                    @forelse ($announcements as $announcement)
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div class="mr-3">
                                                <span>{{ $announcement->announcement }}</span>
                                                <span
                                                    class="badge badge-secondary ml-2">{{ ucfirst($announcement->type) }}</span>
                                            </div>
                                            <small class="text-muted text-nowrap">
                                                {{ optional($announcement->created_at)->format('d-m-Y') }}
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

@section('customJs')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (Auth::guard('teacher')->user()->date_of_birth &&
            \Carbon\Carbon::parse(Auth::guard('teacher')->user()->date_of_birth)->isBirthday())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: '🎂 Happy Birthday! 🎉',
                    html: `
                <div style="font-family: 'Poppins', sans-serif; text-align: center;">
                    <div style="font-size: 4rem; margin-bottom: 10px;" class="animate__animated animate__bounceIn">
                        🎁🎈
                    </div>
                    <h4 style="color: #ff4757; font-weight: 700; margin-bottom: 8px;">
                        Wishing You a Great Day, {{ Auth::guard('teacher')->user()->name }}!
                    </h4>
                    <p style="color: #57606f; font-size: 0.95rem; line-height: 1.5;">
                        May your year ahead be filled with success, continuous learning, and amazing achievements!
                    </p>
                </div>
            `,
                    showClass: {
                        popup: 'animate__animated animate__backInDown'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOutUp'
                    },
                    confirmButtonText: 'Thank You! ❤️',
                    confirmButtonColor: '#ff4757',
                    borderRadius: '20px'
                });
            });
        </script>
    @endif
    <script>
        document.addEventListener('DOMContentLoaded', async function() {
            @foreach ($announcements as $announcement)
                await Swal.fire({
                    title: '📢 Announcement for {{ $announcement->type }}',
                    html: `{{ $announcement->announcement }}`,
                    icon: 'info',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#3085d6'
                });
            @endforeach
        });
    </script>
@endsection
