@extends('admin/layout')
@section('title')
Admin | Fee Structure Update
@endsection
@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Update Fee Structure</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Fee Structure</li>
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
                                <h3 class="card-title">Edit fee structure</h3>
                                <div class="card-tools mt-1">
                                    <a href="{{ route('feeStructure.index') }}" class="small">All fee structures &rarr;</a>
                                </div>
                            </div>


                            <form action="{{ route('feeStructure.update', $data->id) }}" method="POST">
                                @csrf
                                @method('Put')
                                <div class="card-body">

                                    {{-- class, year, fee head --}}
                                    <h6 class="font-weight-bold mb-3">Fee structure</h6>
                                    <div class="row">
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="class_id">Class</label>
                                            <select name="class_id" id="class_id"
                                                class="form-control @error('class_id') is-invalid @enderror">
                                                <option disabled selected>Update Class</option>
                                                @foreach ($classes as $class)
                                                    <option value="{{ $class->id }}"
                                                        @if (old('class_id', $data->class_id) == $class->id) selected @endif>
                                                        {{ $class->Class }}</option>
                                                @endforeach
                                            </select>
                                            @error('class_id')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="academic_year_id">Academic Year</label>
                                            <select name="academic_year_id" id="academic_year_id"
                                                class="form-control @error('academic_year_id') is-invalid @enderror">
                                                <option disabled selected>Update Academic Year</option>
                                                @foreach ($academic_years as $academic_year)
                                                    <option value="{{ $academic_year->id }}"
                                                        @if (old('academic_year_id', $data->academic_year_id) == $academic_year->id) selected @endif>

                                                        {{ $academic_year->Academic_Year }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('academic_year_id')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 col-lg-4">
                                            <label for="fee_head_id">Fee Head</label>
                                            <select name="fee_head_id" id="fee_head_id"
                                                class="form-control @error('fee_head_id') is-invalid @enderror">
                                                <option disabled selected>Update Fee Head</option>
                                                @foreach ($feeHeads as $feeHead)
                                                    <option value="{{ $feeHead->id }}"
                                                        @if (old('fee_head_id', $data->fee_head_id) == $feeHead->id) selected @endif>
                                                        {{ $feeHead->Fee_Head }}</option>
                                                @endforeach
                                            </select>
                                            @error('fee_head_id')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <hr>

                                    {{-- monthly fee --}}
                                    <h6 class="font-weight-bold mb-1">Monthly fee</h6>
                                    <p class="text-muted small mb-3">Leave a month empty if there is no fee for it.</p>
                                    @php
                                        $months = [
                                            'january' => 'January',
                                            'february' => 'February',
                                            'march' => 'March',
                                            'april' => 'April',
                                            'may' => 'May',
                                            'june' => 'June',
                                            'july' => 'July',
                                            'auguest' => 'August',
                                            'september' => 'September',
                                            'october' => 'October',
                                            'november' => 'November',
                                            'december' => 'December',
                                        ];
                                    @endphp
                                    <div class="row">
                                        @foreach ($months as $field => $label)
                                            <div class="form-group col-6 col-md-4 col-lg-3 {{ $loop->last ? 'mb-0' : '' }}">
                                                <label for="{{ $field }}">{{ $label }}</label>
                                                <input type="text" name="{{ $field }}" id="{{ $field }}"
                                                    value="{{ old($field, $data->$field) }}" class="form-control"
                                                    placeholder="Amount">
                                            </div>
                                        @endforeach
                                    </div>

                                </div>

                                <div class="card-footer text-right">
                                    <a href="{{ route('feeStructure.index') }}"
                                        class="btn btn-outline-secondary mr-2">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Update Fee Structure</button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection
