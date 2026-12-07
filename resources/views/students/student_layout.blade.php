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

    {{-- student panel look. Change the colors in :root to retheme --}}
    <style>
        :root {
            --navy: #12162b;
            --navy-hover: rgba(255, 255, 255, .07);
            --text-dim: #9aa3c7;
            --nav-text: #c9cfe8;
            --accent: #4252e0;
            --accent-dark: #3543c4;
            --accent-soft: #eef0fb;
            --page: #f3f4f8;
            --line: #e3e6f0;
            --ink: #1c2033;
            --muted: #6b7280;
            --font: 'Plus Jakarta Sans', 'Source Sans Pro', -apple-system, 'Segoe UI', sans-serif;
        }

        /* page */
        body,
        .main-sidebar {
            font-family: var(--font);
        }

        .content-wrapper {
            background: var(--page);
        }

        .content-header h1 {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--ink);
        }

        a {
            color: var(--accent);
        }

        a:hover {
            color: var(--accent-dark);
        }

        /* top bar */
        .main-header.navbar {
            background: #fff;
            border-bottom: 1px solid var(--line);
        }

        .main-header.navbar .navbar-nav .nav-link {
            color: var(--ink);
        }

        .main-header.navbar .today-pill {
            background: var(--accent-soft);
            color: var(--accent);
            border-radius: 999px;
            padding: .3rem .85rem;
            margin-left: .5rem;
            font-size: .85rem;
            font-weight: 500;
        }

        .main-header.navbar .user-label {
            font-weight: 500;
        }

        /* sidebar */
        .main-sidebar.sidebar-dark-primary {
            background: var(--navy);
        }

        .main-sidebar.sidebar-dark-primary .brand-link {
            display: flex;
            align-items: center;
            height: calc(3.5rem + 1px);
            padding: 0 .5rem;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            color: #fff;
        }

        .brand-link .brand-mark {
            flex: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            margin: 0 .65rem 0 .8rem;
            background: var(--accent);
            color: #fff;
            border-radius: 9px;
            font-size: .95rem;
        }

        .brand-link .brand-text {
            color: #fff;
            font-weight: 700;
            font-size: 1.2rem;
            line-height: 1;
        }

        .main-sidebar.sidebar-dark-primary .nav-header {
            color: #6f78a3;
            font-size: .68rem;
            font-weight: 600;
            letter-spacing: .12em;
            text-transform: uppercase;
            padding: 1.1rem .8rem .35rem;
        }

        .main-sidebar.sidebar-dark-primary .nav-sidebar .nav-link {
            color: var(--nav-text);
            border-radius: 10px;
        }

        .main-sidebar.sidebar-dark-primary .nav-sidebar .nav-icon {
            color: var(--text-dim);
        }

        .main-sidebar.sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link:hover,
        .main-sidebar.sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link:focus {
            background: var(--navy-hover);
            color: #fff;
        }

        .main-sidebar.sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active {
            background: var(--accent);
            color: #fff;
            box-shadow: none;
        }

        .main-sidebar.sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active .nav-icon {
            color: #fff;
        }

        .main-sidebar .nav-sidebar .nav-link:focus-visible {
            outline: 2px solid #fff;
            outline-offset: -2px;
        }


        .card {
            border: 1px solid var(--line);
            border-radius: 10px;
            box-shadow: 0 1px 2px rgba(18, 22, 43, .04);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--line);
            padding: .85rem 1.1rem;
        }

        .card-title {
            font-weight: 600;
            font-size: 1.05rem;
            color: var(--ink);
        }

        .table thead th {
            border-top: 0;
            border-bottom: 1px solid var(--line);
            color: var(--muted);
            font-weight: 600;
            font-size: .9rem;
        }

        .table td,
        .table th {
            border-top: 1px solid #eceef6;
        }

        .table-hover tbody tr:hover {
            background: #f7f8fc;
        }

        .btn-primary {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }

        .btn-primary:hover,
        .btn-primary:focus,
        .btn-primary:not(:disabled):not(.disabled):active {
            background: var(--accent-dark);
            border-color: var(--accent-dark);
            color: #fff;
        }

        .btn-primary:focus {
            box-shadow: 0 0 0 .2rem rgba(66, 82, 224, .35);
        }

        .btn-outline-primary {
            color: var(--accent);
            border-color: var(--accent);
        }

        .btn-outline-primary:hover {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 .2rem rgba(66, 82, 224, .2);
        }

        /* footer */
        .main-footer {
            background: #fff;
            border-top: 1px solid var(--line);
            color: var(--muted);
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
                    <span class="nav-link user-label"><i class="fas fa-user-circle mr-1"></i> Student</span>
                </li>
            </ul>
        </nav>


        <aside class="main-sidebar sidebar-dark-primary elevation-4">


            <a href="{{ route('student.dashboard') }}" class="brand-link">
                <span class="brand-mark"><i class="fas fa-graduation-cap"></i></span>
                <span class="brand-text">CampusCore</span>
            </a>

            <div class="sidebar">

                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">

                        <li class="nav-header">Learning</li>

                        <li class="nav-item">
                            <a href="{{ route('student.dashboard') }}"
                                class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('student.classSchedule') }}"
                                class="nav-link {{ request()->routeIs('student.classSchedule') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-chalkboard-teacher"></i>
                                <p>Class Schedule</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('student.timeTable') }}"
                                class="nav-link {{ request()->routeIs('student.timeTable') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-calendar-alt"></i>
                                <p>My Time Table</p>
                            </a>
                        </li>

                        <li class="nav-header">Account</li>

                        <li class="nav-item">
                            <a href="{{ route('student.changePassword') }}"
                                class="nav-link {{ request()->routeIs('student.changePassword') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-key"></i>
                                <p>Change Password</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('student.logout') }}"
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
            <div class="float-right d-none d-sm-inline-block">Student Portal</div>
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
