@extends('admin/layout')
@section('title')
Admin | Announcement
@endsection
@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Add Announcement</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Announcements</li>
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
                                <h3 class="card-title">New announcement</h3>
                                <div class="card-tools mt-1">
                                    <a href="{{ route('announcement.index') }}" class="small">All announcements &rarr;</a>
                                </div>
                            </div>


                            <form action="{{ route('announcement.store') }}" method="POST">
                                @csrf
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="announcement">Announcement</label>

                                        <input type="text" name="announcement" id="announcement"
                                            value="{{ old('announcement') }}"
                                            class="form-control @error('announcement') is-invalid @enderror"
                                            placeholder="Make an Announcement">
                                        @error('announcement')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-0">
                                        <label for="type">Broadcast to</label>
                                        <select name="type" id="type"
                                            class="form-control @error('type') is-invalid @enderror">
                                            <option disabled selected>Select Announcement Type</option>
                                            <option value="all" @if (old('type') == 'all') selected @endif>All Users
                                            </option>
                                            <option value="parents" @if (old('type') == 'parents') selected @endif>Parents
                                                Only</option>
                                            <option value="teachers" @if (old('type') == 'teachers') selected @endif>
                                                Teachers Only</option>
                                            <option value="students" @if (old('type') == 'students') selected @endif>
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
