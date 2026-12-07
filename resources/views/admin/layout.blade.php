<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <base href="{{ asset('admincss') }}/" />

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min2167.css?v=3.2.0">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 0.92rem; color: #1e293b; }
        .main-header { border-bottom: 1px solid #e2e8f0 !important; background: #ffffff; }
        .content-wrapper { background-color: #f8fafc; }
        .main-sidebar { background-color: #162032 !important; }
        .brand-link { border-bottom: 1px solid rgba(255,255,255,0.08) !important; padding: 0.9rem 1rem; }
        .brand-mark { width: 32px; height: 32px; border-radius: 8px; background: #2563eb; color: #fff; display: inline-flex; align-items: center; justify-content: center; margin-right: 10px; font-size: 0.95rem; }
        .nav-header { font-size: 0.68rem !important; letter-spacing: 0.08em; color: #64748b !important; padding: 0.9rem 1rem 0.35rem !important; font-weight: 700; }
        .nav-sidebar .nav-link { border-radius: 6px; margin-bottom: 2px; color: #cbd5e1; padding: 0.55rem 0.85rem; }
        .nav-sidebar .nav-link:hover { background: rgba(255,255,255,0.06); color: #fff; }
        .nav-sidebar > .nav-item > .nav-link.active { background: #2563eb !important; color: #fff !important; box-shadow: none !important; }
        .nav-treeview .nav-link { padding-left: 2.2rem; font-size: 0.86rem; position: relative; }
        .nav-treeview .nav-link::before { content: ""; width: 5px; height: 5px; border-radius: 50%; background: #64748b; position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); }
        .nav-treeview .nav-link.active { background: rgba(37, 99, 235, 0.16) !important; color: #93c5fd !important; }
        .nav-treeview .nav-link.active::before { background: #60a5fa; }
        .card { border: 1px solid #e2e8f0; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04); border-radius: 10px; }
        .session-pill { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; border-radius: 20px; padding: 4px 12px; font-size: 0.78rem; font-weight: 600; }
        .main-footer { border-top: 1px solid #e2e8f0; background: #fff; font-size: 0.82rem; color: #64748b; padding: 0.75rem 1.25rem; }
    </style>
    @yield('customCss')
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav align-items-center">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block ml-2">
                <span class="session-pill"><i class="far fa-calendar-check mr-1"></i> Session {{ date('Y') }}–{{ date('y') + 1 }}</span>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto align-items-center">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('announcement.index') }}" title="Notice Board">
                    <i class="far fa-bell"></i>
                </a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link d-flex align-items-center" data-toggle="dropdown" href="#">
                    <span class="mr-2 d-none d-md-inline text-dark font-weight-medium">Admin Office</span>
                    <i class="fas fa-user-circle fa-lg text-secondary"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a href="{{ route('admin.dashboard') }}" class="dropdown-item">
                        <i class="fas fa-sliders-h mr-2 text-muted"></i> Dashboard
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('admin.logout') }}" class="dropdown-item text-danger">
                        
                        <i class="fas fa-sign-out-alt mr-2"></i> Sign Out
                    </a>
                </div>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary">
        <a href="{{ route('admin.dashboard') }}" class="brand-link d-flex align-items-center">
            <span class="brand-mark"><i class="fas fa-graduation-cap"></i></span>
            <span class="brand-text font-weight-bold text-white">CampusCore</span>
        </a>

        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-th-large"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">ACADEMICS</li>

                    <li class="nav-item {{ request()->routeIs('academicYear.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('academicYear.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-calendar"></i>
                            <p>Academic Year <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="{{ route('academicYear.create') }}" class="nav-link {{ request()->routeIs('academicYear.create') ? 'active' : '' }}"><p>Add Academic Year</p></a></li>
                            <li class="nav-item"><a href="{{ route('academicYear.index') }}" class="nav-link {{ request()->routeIs('academicYear.index') ? 'active' : '' }}"><p>All Academic Years</p></a></li>
                        </ul>
                    </li>

                    <li class="nav-item {{ request()->routeIs('classes.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('classes.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-door-open"></i>
                            <p>Classes <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="{{ route('classes.create') }}" class="nav-link {{ request()->routeIs('classes.create') ? 'active' : '' }}"><p>Add Class</p></a></li>
                            <li class="nav-item"><a href="{{ route('classes.index') }}" class="nav-link {{ request()->routeIs('classes.index') ? 'active' : '' }}"><p>All Classes</p></a></li>
                        </ul>
                    </li>

                    <li class="nav-item {{ request()->routeIs('subjects.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('subjects.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-book"></i>
                            <p>Subjects <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="{{ route('subjects.create') }}" class="nav-link {{ request()->routeIs('subjects.create') ? 'active' : '' }}"><p>Add Subject</p></a></li>
                            <li class="nav-item"><a href="{{ route('subjects.index') }}" class="nav-link {{ request()->routeIs('subjects.index') ? 'active' : '' }}"><p>All Subjects</p></a></li>
                        </ul>
                    </li>

                    <li class="nav-item {{ request()->routeIs('assign_subject.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('assign_subject.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-layer-group"></i>
                            <p>Class Subjects <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="{{ route('assign_subject.create') }}" class="nav-link {{ request()->routeIs('assign_subject.create') ? 'active' : '' }}"><p>Assign Subject</p></a></li>
                            <li class="nav-item"><a href="{{ route('assign_subject.index') }}" class="nav-link {{ request()->routeIs('assign_subject.index') ? 'active' : '' }}"><p>Assigned Subjects</p></a></li>
                        </ul>
                    </li>

                    <li class="nav-item {{ request()->routeIs('time_table.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('time_table.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-clock"></i>
                            <p>Time Table <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="{{ route('time_table.create') }}" class="nav-link {{ request()->routeIs('time_table.create') ? 'active' : '' }}"><p>Create Time Table</p></a></li>
                            <li class="nav-item"><a href="{{ route('time_table.index') }}" class="nav-link {{ request()->routeIs('time_table.index') ? 'active' : '' }}"><p>All Time Tables</p></a></li>
                        </ul>
                    </li>

                    <li class="nav-header">PEOPLE</li>

                    <li class="nav-item {{ request()->routeIs('students.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-graduate"></i>
                            <p>Students <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="{{ route('students.create') }}" class="nav-link {{ request()->routeIs('students.create') ? 'active' : '' }}"><p>Add Student</p></a></li>
                            <li class="nav-item"><a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.index') ? 'active' : '' }}"><p>All Students</p></a></li>
                        </ul>
                    </li>

                    <li class="nav-item {{ request()->routeIs('teachers.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('teachers.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chalkboard-teacher"></i>
                            <p>Teachers <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="{{ route('teachers.create') }}" class="nav-link {{ request()->routeIs('teachers.create') ? 'active' : '' }}"><p>Add Teacher</p></a></li>
                            <li class="nav-item"><a href="{{ route('teachers.index') }}" class="nav-link {{ request()->routeIs('teachers.index') ? 'active' : '' }}"><p>All Teachers</p></a></li>
                        </ul>
                    </li>

                    <li class="nav-item {{ request()->routeIs('assignTeacherToClass.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('assignTeacherToClass.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-check"></i>
                            <p>Teacher Allocation <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="{{ route('assignTeacherToClass.create') }}" class="nav-link {{ request()->routeIs('assignTeacherToClass.create') ? 'active' : '' }}"><p>Assign Teacher</p></a></li>
                            <li class="nav-item"><a href="{{ route('assignTeacherToClass.index') }}" class="nav-link {{ request()->routeIs('assignTeacherToClass.index') ? 'active' : '' }}"><p>Assigned Teachers</p></a></li>
                        </ul>
                    </li>

                    <li class="nav-header">FEES & NOTICES</li>

                    <li class="nav-item {{ request()->routeIs('feeHead.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('feeHead.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tags"></i>
                            <p>Fee Heads <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="{{ route('feeHead.create') }}" class="nav-link {{ request()->routeIs('feeHead.create') ? 'active' : '' }}"><p>Add Fee Head</p></a></li>
                            <li class="nav-item"><a href="{{ route('feeHead.index') }}" class="nav-link {{ request()->routeIs('feeHead.index') ? 'active' : '' }}"><p>All Fee Heads</p></a></li>
                        </ul>
                    </li>

                    <li class="nav-item {{ request()->routeIs('feeStructure.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('feeStructure.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-invoice-dollar"></i>
                            <p>Fee Structure <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="{{ route('feeStructure.create') }}" class="nav-link {{ request()->routeIs('feeStructure.create') ? 'active' : '' }}"><p>Add Fee Structure</p></a></li>
                            <li class="nav-item"><a href="{{ route('feeStructure.index') }}" class="nav-link {{ request()->routeIs('feeStructure.index') ? 'active' : '' }}"><p>All Fee Structures</p></a></li>
                        </ul>
                    </li>

                    <li class="nav-item {{ request()->routeIs('announcement.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('announcement.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-bullhorn"></i>
                            <p>Announcements <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="{{ route('announcement.create') }}" class="nav-link {{ request()->routeIs('announcement.create') ? 'active' : '' }}"><p>Add Announcement</p></a></li>
                            <li class="nav-item"><a href="{{ route('announcement.index') }}" class="nav-link {{ request()->routeIs('announcement.index') ? 'active' : '' }}"><p>All Announcements</p></a></li>
                        </ul>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    @yield('content')

    <footer class="main-footer">
        <span>&copy; {{ date('Y') }} CampusCore School Management</span>
        <span class="float-right d-none d-sm-inline">Academic Portal</span>
    </footer>

</div>

<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<script src="dist/js/adminlte2167.js?v=3.2.0"></script>
@yield('customJs')
</body>
</html>