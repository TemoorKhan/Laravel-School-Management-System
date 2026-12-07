@extends('admin/layout')
@section('title')
Admin | Fee Structures Table
@endsection
@section('customCss')
    <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

    <style>
        /* table head: quiet, no heavy borders */
        #example1 thead th {
            border-top: 0;
            border-bottom: 1px solid #dfe3e8;
            color: #6b7280;
            font-weight: 600;
            font-size: .9rem;
        }

        #example1 td {
            vertical-align: middle;
        }

        /* export buttons: light, separate, not one dark bar */
        #example1_wrapper .dt-buttons.btn-group {
            gap: .35rem;
        }

        #example1_wrapper .dt-buttons .btn {
            background: #fff;
            border: 1px solid #ced4da;
            color: #374151;
            border-radius: .25rem !important;
            font-size: .85rem;
        }

        #example1_wrapper .dt-buttons .btn:hover {
            background: #f3f4f6;
        }

        /* row action buttons */
        .row-actions .btn {
            padding: .15rem .5rem;
        }

        /* class and academic year filters above the table */
        .class-filter select {
            min-width: 180px;
        }

        /* month amounts: compact and centered */
        #example1 .month-col {
            text-align: center;
            white-space: nowrap;
        }
    </style>
@endsection

@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Fee Structure</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Fee Structure</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">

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
                                <h3 class="card-title">Fee structure list</h3>
                                <div class="card-tools">
                                    <a href="{{ route('feeStructure.create') }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-plus mr-1"></i> Add fee structure
                                    </a>
                                </div>
                            </div>


                            <div class="card-body">

                                <form method="get" class="form-inline class-filter mb-3">
                                    <select name="class_id" aria-label="Select Class"
                                        class="form-control form-control-sm @error('class_id') is-invalid @enderror">
                                        <option value=''>All Classes</option>
                                        @foreach ($classes as $class)
                                            <option value="{{ $class->id }}"
                                                @if (request('class_id') == $class->id) selected @endif>
                                                {{ $class->Class }}</option>
                                        @endforeach
                                    </select>
                                    <select name="academic_year_id" aria-label="Select Academic Year"
                                        class="form-control form-control-sm ml-2 @error('academic_year_id') is-invalid @enderror">
                                        <option value="">All Academic Years</option>
                                        @foreach ($academic_years as $academic_year)
                                            <option value="{{ $academic_year->id }}"
                                                @if (request('academic_year_id') == $academic_year->id) selected @endif>
                                                {{ $academic_year->Academic_Year }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-sm btn-primary ml-2" type="submit">Filter</button>
                                </form>

                                @php
                                    $months = [
                                        'january' => 'Jan',
                                        'february' => 'Feb',
                                        'march' => 'Mar',
                                        'april' => 'Apr',
                                        'may' => 'May',
                                        'june' => 'Jun',
                                        'july' => 'Jul',
                                        'auguest' => 'Aug',
                                        'september' => 'Sep',
                                        'october' => 'Oct',
                                        'november' => 'Nov',
                                        'december' => 'Dec',
                                    ];
                                @endphp

                                <table id="example1" class="table table-hover" data-order='[[0, "desc"]]'>
                                    <thead>
                                        <tr>
                                            <th style="width: 50px;">ID</th>
                                            <th>Class</th>
                                            <th>Academic Year</th>
                                            <th>Fee Head</th>
                                            @foreach ($months as $label)
                                                <th class="month-col">{{ $label }}</th>
                                            @endforeach
                                            <th class="text-right" style="width: 110px;" data-orderable="false">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $datum)
                                            <tr>
                                                <td>{{ $datum->id }}</td>
                                                <td>{{ $datum->class->Class }}</td>
                                                <td>{{ $datum->academic_year->Academic_Year }}</td>
                                                <td>{{ $datum->feeHead->Fee_Head }}</td>
                                                @foreach ($months as $field => $label)
                                                    <td class="month-col">{{ $datum->$field ?: '-' }}</td>
                                                @endforeach
                                                <td class="text-right row-actions text-nowrap">
                                                    <a class="btn btn-sm btn-outline-primary" title="Update"
                                                        aria-label="Update"
                                                        href="{{ route('feeStructure.edit', $datum->id) }}"><i
                                                            class="fas fa-pen"></i></a>
                                                    <form class="d-inline"
                                                        action="{{ route('feeStructure.destroy', $datum->id) }}"
                                                        method="POST">@csrf
                                                        @method('Delete')
                                                        <button onclick="return confirm('Are you sure want to delete?')"
                                                            class="btn btn-sm btn-outline-danger" title="Delete"
                                                            aria-label="Delete" type="submit"><i
                                                                class="fas fa-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach

                                    </tbody>

                                </table>
                            </div>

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

    <script src="dist/js/adminlte.min2167.js?v=3.2.0"></script>

    <script src="dist/js/demo.js"></script>

    <script>
        $(function() {
            $("#example1").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
            $('#example2').DataTable({
                "paging": true,
                "lengthChange": false,
                "searching": false,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
            });
        });
    </script>
@endsection
