@extends('admin/layout')
@section('title')
Admin | Subject Update
@endsection
@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Update Subject</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Subject</li>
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
                                <h3 class="card-title">Edit subject</h3>
                                <div class="card-tools mt-1">
                                    <a href="{{ route('subjects.index') }}" class="small">All subjects &rarr;</a>
                                </div>
                            </div>


                            <form action="{{ route('subjects.update', $data->id) }}" method="POST">
                                @method('PUT')
                                @csrf
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="subject">Subject</label>

                                        <input type="text" id="subject" value="{{old('subject', $data->subject )}}" name="subject"
                                            class="form-control @error('subject') is-invalid @enderror"
                                            placeholder="Update Subject">
                                        @error('subject')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-0">
                                        <label for="type">Type</label>
                                        <select name="type" id="type"
                                            class="form-control @error('type') is-invalid @enderror">
                                            <option disabled>Select Subject Type</option>
                                            <option @if ($data->type == 'practical') selected @endif value="practical">
                                                Practical</option>
                                            <option @if ($data->type == 'theoritical') selected @endif value="theoritical">
                                                Theoritical</option>
                                            <option @if ($data->type == 'both') selected @endif value="Both">
                                                Both</option>


                                        </select>

                                        @error('type')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="card-footer text-right">
                                    <a href="{{ route('subjects.index') }}"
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
