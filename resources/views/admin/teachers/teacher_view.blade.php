@extends('admin/layout')
@section('title')
Admin | Teacher View
@endsection
@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>{{ $data->name }}</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('teachers.index') }}">Teachers</a></li>
                            <li class="breadcrumb-item active">Teacher</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                @if (session('success'))
                    <div class="alert alert-success d-flex align-items-center justify-content-between" role="alert">
                        <span>{{ session('success') }}</span>
                        <button type="button" class="close" aria-label="Close"
                            onclick="this.closest('.alert').remove()">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="row">

                    {{-- profile and contact --}}
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Teacher profile</h3>
                            </div>
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <img class="img-thumbnail"
                                        style="width: 180px; height: 180px; object-fit: cover;"
                                        src="{{ asset('/storage/' . $data->photo) }}" alt="Teacher's Picture">
                                    <h5 class="mt-3 mb-0">{{ $data->name }}</h5>
                                </div>

                                <dl class="row mb-0">
                                    <dt class="col-4 text-muted font-weight-normal">Email</dt>
                                    <dd class="col-8 text-break">{{ $data->email ?: '—' }}</dd>

                                    <dt class="col-4 text-muted font-weight-normal">Phone</dt>
                                    <dd class="col-8">{{ $data->phone ?: '—' }}</dd>

                                    <dt class="col-4 text-muted font-weight-normal">Role</dt>
                                    <dd class="col-8">{{ $data->role ?: '—' }}</dd>

                                    <dt class="col-4 text-muted font-weight-normal">Joining</dt>
                                    <dd class="col-8 mb-0">{{ optional($data->created_at)->format('d M Y') }}</dd>
                                </dl>
                            </div>
                            <div class="card-footer">
                                <a href="{{ route('teachers.edit', $data->id) }}"
                                    class="btn btn-sm btn-outline-primary">Edit teacher</a>
                            </div>
                        </div>
                    </div>

                    {{-- personal and professional --}}
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Personal info</h3>
                            </div>
                            <div class="card-body">
                                <dl class="row mb-0">
                                    <dt class="col-sm-4 text-muted font-weight-normal">Gender</dt>
                                    <dd class="col-sm-8">{{ ucfirst($data->gender) ?: '—' }}</dd>

                                    <dt class="col-sm-4 text-muted font-weight-normal">CNIC</dt>
                                    <dd class="col-sm-8">{{ $data->cnic ?: '—' }}</dd>

                                    <dt class="col-sm-4 text-muted font-weight-normal">Date of Birth</dt>
                                    <dd class="col-sm-8">{{ $data->date_of_birth ?: '—' }}</dd>

                                    <dt class="col-sm-4 text-muted font-weight-normal">Address</dt>
                                    <dd class="col-sm-8 mb-0">{{ $data->Address ?: '—' }}</dd>
                                </dl>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Professional</h3>
                            </div>
                            <div class="card-body">
                                <dl class="row mb-0">
                                    <dt class="col-sm-4 text-muted font-weight-normal">Qualification</dt>
                                    <dd class="col-sm-8">{{ $data->qualification ?: '—' }}</dd>

                                    <dt class="col-sm-4 text-muted font-weight-normal">Specialization</dt>
                                    <dd class="col-sm-8">{{ $data->specialization ?: '—' }}</dd>

                                    <dt class="col-sm-4 text-muted font-weight-normal">Experience</dt>
                                    <dd class="col-sm-8">{{ $data->experience ?: '—' }}</dd>

                                    <dt class="col-sm-4 text-muted font-weight-normal">CV</dt>
                                    <dd class="col-sm-8 mb-0">
                                        @if ($data->cv)
                                            <a href="{{ asset('/storage/' . $data->cv) }}"
                                                class="btn btn-sm btn-outline-success" target="_blank">View CV</a>
                                        @else
                                            —
                                        @endif
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>

    </div>
@endsection
