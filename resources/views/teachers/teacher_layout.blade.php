<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&amp;display=fallback">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap">
    <base href="{{ asset('admincss') }}/" />

    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">

    <link rel="stylesheet" href="../../../code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">

    <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">

    <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">

    <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">

    <link rel="stylesheet" href="dist/css/adminlte.min2167.css?v=3.2.0">

    <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">

    <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">

    <link rel="stylesheet" href="plugins/summernote/summernote-bs4.min.css">


    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.92rem;
            color: #1e293b;
        }

        .main-header {
            border-bottom: 1px solid #e2e8f0 !important;
            background: #ffffff;
        }

        .content-wrapper {
            background-color: #f8fafc;
        }

        .main-sidebar {
            background-color: #162032 !important;
        }

        .brand-link {
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
            padding: 0.9rem 1rem;
        }

        .brand-mark {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #2563eb;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-size: 0.95rem;
        }

        .nav-header {
            font-size: 0.68rem !important;
            letter-spacing: 0.08em;
            color: #64748b !important;
            padding: 0.9rem 1rem 0.35rem !important;
            font-weight: 700;
        }

        .nav-sidebar .nav-link {
            border-radius: 6px;
            margin-bottom: 2px;
            color: #cbd5e1;
            padding: 0.55rem 0.85rem;
        }

        .nav-sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.06);
            color: #fff;
        }

        .nav-sidebar>.nav-item>.nav-link.active {
            background: #2563eb !important;
            color: #fff !important;
            box-shadow: none !important;
        }

        .nav-treeview .nav-link {
            padding-left: 2.2rem;
            font-size: 0.86rem;
            position: relative;
        }

        .nav-treeview .nav-link::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #64748b;
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
        }

        .nav-treeview .nav-link.active {
            background: rgba(37, 99, 235, 0.16) !important;
            color: #93c5fd !important;
        }

        .nav-treeview .nav-link.active::before {
            background: #60a5fa;
        }

        .card {
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            border-radius: 10px;
        }

        .session-pill {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .main-footer {
            border-top: 1px solid #e2e8f0;
            background: #fff;
            font-size: 0.82rem;
            color: #64748b;
            padding: 0.75rem 1.25rem;
        }
    </style>

    @yield('customCss')
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">



        <nav class="main-header navbar navbar-expand navbar-white navbar-light">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i
                            class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <span class="nav-link today-pill"><i class="far fa-calendar-alt mr-1"></i>
                        {{ now()->format('l, j F Y') }}</span>
                </li>
            </ul>

            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <span class="nav-link user-label"><i class="fas fa-user-circle mr-1"></i> Teacher</span>
                </li>
            </ul>
        </nav>


        <aside class="main-sidebar sidebar-dark-primary elevation-4">


            <a href="{{ route('teacher.dashboard') }}" class="brand-link">
                <span class="brand-mark"><i class="fas fa-graduation-cap"></i></span>
                <span class="brand-text">CampusCore</span>
            </a>

            <div class="sidebar">

                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">

                        <li class="nav-header">Teaching</li>

                        <li class="nav-item">
                            <a href="{{ route('teacher.dashboard') }}"
                                class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('teacher.teacherAllocation') }}"
                                class="nav-link {{ request()->routeIs('teacher.teacherAllocation') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-chalkboard-teacher"></i>
                                <p>Teacher Allocation</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('teacher.timeTable') }}"
                                class="nav-link {{ request()->routeIs('teacher.timeTable') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-calendar-alt"></i>
                                <p>Teacher Timetable</p>
                            </a>
                        </li>

                        <li class="nav-header">Account</li>

                        <li class="nav-item">
                            <a href="{{ route('teacher.updatePassword') }}"
                                class="nav-link {{ request()->routeIs('teacher.updatePassword') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-key"></i>
                                <p>Change Password</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('teacher.logout') }}"
                                onclick="return confirm('Are you sure you want to logout your account?')"
                                class="nav-link">
                                <i class="nav-icon fas fa-sign-out-alt"></i>
                                <p>Click to Logout</p>
                            </a>
                        </li>

                    </ul>
                </nav>

            </div>

        </aside>

        @yield('content')

        <footer class="main-footer">
            &copy; {{ date('Y') }} CampusCore School Management
            <div class="float-right d-none d-sm-inline-block">Teacher Portal</div>
        </footer>

    </div>


    <script src="plugins/jquery/jquery.min.js"></script>

    <script src="plugins/jquery-ui/jquery-ui.min.js"></script>

    <script>
        $.widget.bridge('uibutton', $.ui.button)
    </script>

    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="plugins/chart.js/Chart.min.js"></script>

    <script src="plugins/jquery-knob/jquery.knob.min.js"></script>

    <script src="plugins/moment/moment.min.js"></script>
    <script src="plugins/daterangepicker/daterangepicker.js"></script>

    <script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>

    <script src="plugins/summernote/summernote-bs4.min.js"></script>

    <script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>

    <script src="dist/js/adminlte2167.js?v=3.2.0"></script>


    @yield('customJs')
</body>

</html>
