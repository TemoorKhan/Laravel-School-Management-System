@extends('admin.layout')
@section('title')
Admin | Student Fee Print
@endsection
@section('customCss')
    <style>
        /* the receipt itself: plain paper, thin border */
        .receipt {
            background: #fff;
            border: 1px solid #cfd6d3;
            border-radius: 4px;
            padding: 2rem;
        }

        .receipt .receipt-head {
            border-bottom: 2px solid #1f2a27;
            padding-bottom: .75rem;
            margin-bottom: 1.25rem;
        }

        .receipt .receipt-head h4 {
            font-weight: 700;
            letter-spacing: .01em;
        }

        .receipt dt {
            font-weight: 400;
            color: #6b7280;
        }

        .receipt dd {
            font-weight: 600;
        }

        .receipt .table th {
            background: #f3f4f6;
            border-color: #cfd6d3;
        }

        .receipt .table td,
        .receipt .table th {
            border-color: #cfd6d3;
        }

        .receipt .sign-line {
            display: inline-block;
            min-width: 170px;
            border-top: 1px solid #1f2a27;
            padding-top: .25rem;
            text-align: center;
            font-size: .9rem;
        }

        /* printing: only the receipt, no sidebar, header or buttons */
        @media print {

            .main-sidebar,
            .main-header,
            .main-footer,
            .no-print {
                display: none !important;
            }

            .content-wrapper {
                margin-left: 0 !important;
                background: #fff !important;
                min-height: 0 !important;
            }

            body {
                background: #fff !important;
            }

            .receipt {
                border: 1px solid #000;
            }
        }
    </style>
@endsection

@section('content')
    <div class="content-wrapper">
        <section class="content pt-3">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-8">

                        <!-- toolbar (not printed) -->
                        <div class="no-print d-flex justify-content-between align-items-center mb-3">
                            <a href="{{ url()->previous() }}" class="small">&larr; Back</a>
                            <button type="button" onclick="window.print();" class="btn btn-primary btn-sm">
                                <i class="fas fa-print mr-1"></i> Print
                            </button>
                        </div>

                        <div class="receipt">
                            <!-- Header -->
                            <div class="row receipt-head">
                                <div class="col-7">
                                    <h4 class="mb-0">{{ $institute->name ?? 'TCF School' }}</h4>
                                    <small class="text-muted">Fee Receipt</small>
                                </div>
                                <div class="col-5 text-right">


                                    <strong>Receipt #:</strong> {{ $student_fees->receipt_no ?? 'NA' }}<br>
                                    <strong>Date:</strong>
                                    {{ $student_fees->payment_date ? \Carbon\Carbon::parse($student_fees->payment_date)->format('d-m-y') : 'N/A' }}<br>

                                </div>
                            </div>

                            <!-- Student Info -->
                            <div class="row mb-4">
                                <div class="col-6">
                                    <dl class="row mb-0">
                                        <dt class="col-4">Name</dt>
                                        <dd class="col-8">{{ $data->student_name }}</dd>
                                        <dt class="col-4">Class</dt>
                                        <dd class="col-8 mb-0">{{ $fee_structures->class->Class }}</dd>
                                    </dl>
                                </div>
                                <div class="col-6">
                                    <dl class="row mb-0">
                                        <dt class="col-5 text-right">Roll No</dt>
                                        <dd class="col-7">{{ $data->roll_no }}</dd>
                                        <dt class="col-5 text-right">Month</dt>
                                        <dd class="col-7 mb-0">{{ ucfirst($student_fees->month) }}</dd>
                                    </dl>
                                </div>
                            </div>

                            <!-- Fee Table -->
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th>Description</th>
                                        <th class="text-right" style="width: 150px;">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr>
                                        <td>{{ $fee_structures->feeHead->Fee_Head }}</td>
                                        <td class="text-right">{{ $student_fees->paid_amount }}</td>
                                    </tr>

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th class="text-right">Total Paid:</th>
                                        <th class="text-right">{{ $student_fees->paid_amount }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                            <div class="row" style="margin-top: 4rem;">
                                <div class="col-6">
                                    <span class="sign-line">Parent / Student</span>
                                </div>
                                <div class="col-6 text-right">
                                    <span class="sign-line">Authorized Sign</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
