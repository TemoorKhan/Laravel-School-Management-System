@extends('admin/layout')

@section('title')
Admin | Student Fees
@endsection
@section('customCss')
    <style>
        /* month grid */
        .fee-grid thead th {
            border-top: 0;
            border-bottom: 1px solid #dfe3e8;
            color: #6b7280;
            font-weight: 600;
            font-size: .9rem;
            white-space: nowrap;
        }

        .fee-grid td {
            vertical-align: middle;
        }

        .fee-grid .month-col {
            text-align: center;
            min-width: 84px;
        }

        .fee-grid .custom-control {
            display: inline-block;
            min-height: 1.5rem;
        }
    </style>
@endsection

@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Collect Fee</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('students.index') }}">Students</a></li>
                            <li class="breadcrumb-item active">Collect Fee</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <form action="{{ route('admin.student_fee.store', $data->id) }}" method="POST">
                    @csrf

                    {{-- fee months --}}
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Select fee months</h3>
                            <div class="card-tools mt-1">
                                <a href="{{ url()->previous() }}" class="small">&larr; Back</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small mb-3">Months that are already paid are ticked and locked.</p>

                            <div class="table-responsive">
                                <table class="table table-hover fee-grid mb-0">
                                    <thead>
                                        <tr>
                                            <th>Fee Head</th>
                                            <th class="month-col">Jan</th>
                                            <th class="month-col">Feb</th>
                                            <th class="month-col">Mar</th>
                                            <th class="month-col">Apr</th>
                                            <th class="month-col">May</th>
                                            <th class="month-col">Jun</th>
                                            <th class="month-col">Jul</th>
                                            <th class="month-col">Aug</th>
                                            <th class="month-col">Sep</th>
                                            <th class="month-col">Oct</th>
                                            <th class="month-col">Nov</th>
                                            <th class="month-col">Dec</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $months = [
                                                'january',
                                                'february',
                                                'march',
                                                'april',
                                                'may',
                                                'june',
                                                'july',
                                                'auguest',
                                                'september',
                                                'october',
                                                'november',
                                                'december',
                                            ];
                                        @endphp

                                        @foreach ($fee_structures as $index => $fee_structure)
                                            <tr>

                                                <td class="font-weight-bold">
                                                    <input type="hidden"
                                                        name="student_fee[{{ $index }}][fee_structure_id]"
                                                        value="{{ $fee_structure->id }}">
                                                    {{ $fee_structure->feeHead->Fee_Head }}
                                                </td>
                                                @foreach ($months as $month)
                                                    <td class="month-col">
                                                        @if (!empty($fee_structure->$month))
                                                            <div class="custom-control custom-checkbox">
                                                                <input class="custom-control-input"
                                                                    @if ($student_fee->contains('month', $month)) checked disabled @endif
                                                                    name="student_fee[{{ $index }}][month][]"
                                                                    value="{{ $month }}"
                                                                    id="{{ $month }}{{ $fee_structure->id }}"
                                                                    type="checkbox">
                                                                <label class="custom-control-label"
                                                                    for="{{ $month }}{{ $fee_structure->id }}">{{ $fee_structure->$month }}</label>
                                                            </div>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                @endforeach

                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- payment details --}}
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Payment details</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label for="payment_mode">Payment Mode</label>
                                    <select name="payment_mode" id="payment_mode" class="form-control">
                                        <option selected value="Cash">Cash</option>
                                        <option value="Cheque">Cheque</option>
                                        <option value="Online">Online</option>
                                        <option value="Bank-Transfer">Bank Transfer</option>
                                    </select>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="receipt_no">Receipt Number</label>
                                    <input type="text" class="form-control" name="receipt_no" id="receipt_no"
                                        placeholder="Enter Receipt No">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="payment_date">Payment Date</label>
                                    <input type="date" class="form-control" name="payment_date" id="payment_date">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="bank_name">Bank Name</label>
                                    <input type="text" class="form-control" name="bank_name" id="bank_name"
                                        placeholder="Enter Bank Name">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="branch_name">Branch</label>
                                    <input type="text" class="form-control" name="branch_name" id="branch_name"
                                        placeholder="Enter Branch Name">
                                </div>
                                <div class="col-md-4 form-group mb-0">
                                    <label for="remark">Remark</label>
                                    <input type="text" class="form-control" name="remark" id="remark"
                                        placeholder="NA">
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-right">
                            <button type="submit" class="btn btn-primary">Submit Payment</button>
                        </div>
                    </div>

                </form>

            </div>
        </section>

    </div>
@endsection
