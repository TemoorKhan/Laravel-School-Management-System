@extends('admin/layout')
@section('title')
Admin | Student Fee Details
@endsection
@section('customCss')
    <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

    <style>
        /* tables: quiet head, no heavy borders */
        .fee-table thead th,
        #paymentHistoryTable thead th {
            border-top: 0;
            border-bottom: 1px solid #dfe3e8;
            color: #6b7280;
            font-weight: 600;
            font-size: .9rem;
            white-space: nowrap;
        }

        .fee-table td,
        #paymentHistoryTable td {
            vertical-align: middle;
        }

        /* monthly grid: month columns are narrow and centered */
        .fee-table .month-col {
            text-align: center;
            min-width: 64px;
        }

        .fee-table .paid {
            color: #28a745;
            font-weight: 600;
        }

        .fee-table .unpaid {
            color: #adb5bd;
        }

        /* small label above each summary value */
        .summary-label {
            display: block;
            font-size: .85rem;
            color: #6b7280;
        }
    </style>
@endsection

@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Student Fee Details</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('students.index') }}">Students</a></li>
                            <li class="breadcrumb-item active">Fee Details</li>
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
                        <button type="button" class="close" aria-label="Close" onclick="this.closest('.alert').remove()">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif


                {{-- student summary --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ $data->student_name }}</h3>
                        <div class="card-tools">
                            <a href="{{ route('student.studentFee', $data->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus mr-1"></i> Collect Fee
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <span class="summary-label">Student's Name</span>
                                {{ $data->student_name }}
                            </div>
                            <div class="col-md-4 mb-3">
                                <span class="summary-label">Father's Name</span>
                                {{ $data->father_name }}
                            </div>
                            <div class="col-md-4 mb-3">
                                <span class="summary-label">Student Phone</span>
                                {{ $data->phone }}
                            </div>
                            <div class="col-md-4 mb-md-0 mb-3">
                                <span class="summary-label">Class</span>
                                1
                            </div>
                            <div class="col-md-4 mb-md-0 mb-3">
                                <span class="summary-label">Academic Year</span>
                                {{ $data->academicYear->Academic_Year }}
                            </div>
                            <div class="col-md-4">
                                <span class="summary-label">Admission Date</span>
                                {{ $data->created_at->format('d M Y') }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- monthly fee breakdown --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Monthly fee</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-sm fee-table mb-0">
                                <thead>
                                    <tr>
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

                                        <th>Fee Head</th>
                                        @foreach ($months as $month)
                                            <th class="month-col">{{ ucfirst(substr($month, 0, 3)) }}</th>
                                        @endforeach

                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($fee_structures as $fee_structure)
                                        <tr>

                                            <td class="font-weight-bold">{{ $fee_structure->feeHead->Fee_Head }}</td>

                                            @foreach ($months as $month)
                                                @php
                                                    $paid_fee = $paid_fees
                                                        ->where('fee_structure_id', $fee_structure->id)
                                                        ->where('month', $month)
                                                        ->first();
                                                @endphp
                                                @if ($paid_fee)
                                                    <td class="month-col paid">{{ $fee_structure->$month }}</td>
                                                @else
                                                    <td class="month-col unpaid">-</td>
                                                @endif
                                            @endforeach
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- payment history --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Payment history</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="paymentHistoryTable" class="table table-hover mb-0" data-order='[[0, "desc"]]'>
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">ID</th>
                                        <th>Payment Date</th>
                                        <th>Payment Mode</th>
                                        <th>Receipt No</th>
                                        <th>Bank Name</th>
                                        <th>Branch</th>
                                        <th>Amount</th>
                                        <th>Remark</th>
                                        <th class="text-right" data-orderable="false">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($paid_fees as $paid_fee)
                                        <tr>
                                            <td>{{ $paid_fee->id }}</td>
                                            <td>{{ $paid_fee->payment_date?->format('d M Y') ?? 'N/A' }}</td>
                                            <td><span class="badge badge-success">{{ $paid_fee->payment_mode }}</span>
                                            </td>
                                            <td>{{ $paid_fee->receipt_no }}</td>
                                            <td>
                                                @if ($paid_fee->bank_name)
                                                    {{ $paid_fee->bank_name }}
                                                @else
                                                    -
                                                @endif

                                            </td>
                                            <td>
                                                @if ($paid_fee->branch_name)
                                                    {{ $paid_fee->branch_name }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="font-weight-bold">{{ $paid_fee->paid_amount }}</td>
                                            <td>
                                                @if ($paid_fee->remark)
                                                    {{ $paid_fee->remark }}
                                                @else
                                                    NA
                                                @endif
                                            </td>
                                            <td class="text-right">
                                                <a href="{{ route('student.feePrint', $paid_fee->id) }}" target="blank"
                                                    class="btn btn-sm btn-outline-primary">Print</a>
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </section>

    </div>
@endsection

@section('customJs')
    <script src="plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="plugins/jszip/jszip.min.js"></script>
    <script src="plugins/pdfmake/pdfmake.min.js"></script>
    <script src="plugins/pdfmake/vfs_fonts.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

    <script>
        $(function() {
            $("#paymentHistoryTable").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "searching": false,
                "paging": false,
                "info": false
            });
        });
    </script>
@endsection
