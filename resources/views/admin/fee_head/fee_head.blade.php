@extends('admin/layout')
@section('title')
Admin | Fee Head
@endsection
@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Add Fee Head</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Fee Head</li>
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
                                <h3 class="card-title">New fee head</h3>
                                <div class="card-tools mt-1">
                                    <a href="{{ route('feeHead.index') }}" class="small">All fee heads &rarr;</a>
                                </div>
                            </div>


                            <form action="{{ route('feeHead.store') }}" method="POST">
                                @csrf
                                <div class="card-body">
                                    <div class="form-group mb-0">
                                        <label for="Fee_Head">Fee Head</label>

                                        <input type="text" name="Fee_Head" id="Fee_Head"
                                            value="{{ old('Fee_Head') }}"
                                            class="form-control @error('Fee_Head') is-invalid @enderror"
                                            placeholder="Enter Fee Head">
                                        @error('Fee_Head')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="card-footer text-right">
                                    <a href="{{ route('feeHead.index') }}"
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
