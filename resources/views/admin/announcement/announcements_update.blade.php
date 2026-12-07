@extends('admin/layout')
@section('title')
Admin | Announcement Update
@endsection
@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Update Announcement</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Announcements</li>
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
                                <h3 class="card-title">Edit announcement</h3>
                                <div class="card-tools mt-1">
                                    <a href="{{ route('announcement.index') }}" class="small">All announcements &rarr;</a>
                                </div>
                            </div>


                            <form action="{{ route('announcement.update', $data->id) }}" method="POST">
                                @method('PUT')
                                @csrf
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="announcement">Announcement</label>

                                        <input type="text" id="announcement"
                                            value="{{ old('announcement', $data->announcement) }}"
                                            name="announcement"
                                            class="form-control @error('announcement') is-invalid @enderror"
                                            placeholder="Update Announcement">
                                        @error('announcement')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-0">
                                        <label for="type">Broadcast to</label>
                                        <select name="type" id="type"
                                            class="form-control @error('type') is-invalid @enderror">
                                            <option disabled>Select Announcement Type</option>
                                            <option @if ($data->type == 'all') selected @endif value="all">All
                                                Users</option>
                                            <option @if ($data->type == 'parents') selected @endif value="parent">Parents
                                                Only</option>
                                            <option @if ($data->type == 'teachers') selected @endif value="teacher">
                                                Teachers Only</option>
                                            <option @if ($data->type == 'students') selected @endif value="student">
                                                Students Only</option>
                                        </select>

                                        @error('type')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="card-footer text-right">
                                    <a href="{{ route('announcement.index') }}"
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
