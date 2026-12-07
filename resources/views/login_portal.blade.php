<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in | CampusCore</title>
    <base href="{{ asset('admincss') }}/" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&amp;display=fallback">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap">

    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">

    <link rel="stylesheet" href="dist/css/adminlte.min2167.css?v=3.2.0">

    <style>
        :root {
            --navy: #12162b;
            --accent: #4252e0;
            --accent-soft: #eef0fb;
            --ink: #1c2033;
            --muted: #6b7280;
            --line: #e3e6f0;
            --font: 'Plus Jakarta Sans', 'Source Sans Pro', -apple-system, 'Segoe UI', sans-serif;
        }

        body {
            margin: 0;
            background: #f3f4f8;
            font-family: var(--font);
            color: var(--ink);
        }

        .login-wrap {
            min-height: 100vh;
            display: flex;
        }

        /* left panel */
        .login-side {
            flex: 0 0 42%;
            background: var(--navy);
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 2.5rem;
        }

        .brand {
            display: flex;
            align-items: center;
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: .01em;
        }

        .brand-mark {
            flex: none;
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: var(--accent);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: .7rem;
            font-size: 1rem;
        }

        .side-title {
            font-size: 2.1rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: .5rem;
        }

        .side-note {
            color: #9aa3c7;
            margin: 0;
        }

        .side-foot {
            color: #6b7396;
            font-size: .85rem;
        }

        /* right panel */
        .login-form-side {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.25rem;
        }

        .form-box {
            width: 100%;
            max-width: 380px;
        }

        .form-box h2 {
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: .25rem;
        }

        .form-box .sub {
            color: var(--muted);
            margin-bottom: 1.5rem;
        }

        /* the three role buttons */
        .role-btn {
            display: flex;
            align-items: center;
            width: 100%;
            padding: .9rem 1rem;
            margin-bottom: .75rem;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 10px;
            color: var(--ink);
            text-decoration: none;
            transition: border-color .15s, background .15s;
        }

        .role-btn:hover,
        .role-btn:focus {
            border-color: var(--accent);
            background: var(--accent-soft);
            color: var(--ink);
            text-decoration: none;
            outline: none;
        }

        .role-btn .role-icon {
            flex: none;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: var(--accent-soft);
            color: var(--accent);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: .9rem;
        }

        .role-btn .role-name {
            display: block;
            font-weight: 600;
        }

        .role-btn .role-desc {
            display: block;
            font-size: .85rem;
            color: var(--muted);
        }

        .role-btn .role-go {
            margin-left: auto;
            color: #9aa3c7;
        }

        @media (max-width: 767px) {
            .login-wrap {
                flex-direction: column;
            }

            .login-side {
                flex: none;
                padding: 1.1rem 1.5rem;
            }

            .side-copy,
            .side-foot {
                display: none;
            }

            .login-form-side {
                align-items: flex-start;
                padding-top: 2rem;
            }
        }
    </style>
</head>

<body class="hold-transition">

    @php
        // Put the route name of each login PAGE here (the page with the form, not the form's post route).
        // Run  php artisan route:list  to see the names.
        $roles = [
            ['label' => 'Student', 'desc' => 'View your schedule and time table', 'icon' => 'fa-user-graduate', 'route' => 'student.login'],
            ['label' => 'Teacher', 'desc' => 'View your classes and allocation', 'icon' => 'fa-chalkboard-teacher', 'route' => 'teacher.login'],
            ['label' => 'Admin', 'desc' => 'Manage the school', 'icon' => 'fa-user-shield', 'route' => 'admin.login'],
        ];
    @endphp

    <div class="login-wrap">

        <div class="login-side">
            <div class="brand">
                <span class="brand-mark"><i class="fas fa-graduation-cap"></i></span>
                CampusCore
            </div>

            <div class="side-copy">
                <div class="side-title">School portal</div>
                <p class="side-note">Choose how you want to sign in.</p>
            </div>

            <div class="side-foot">&copy; {{ date('Y') }} CampusCore School Management</div>
        </div>

        <div class="login-form-side">
            <div class="form-box">

                <h2>Sign in</h2>
                <p class="sub">Who is signing in?</p>

                @foreach ($roles as $role)
                    <a href="{{ Route::has($role['route']) ? route($role['route']) : '#' }}" class="role-btn">
                        <span class="role-icon"><i class="fas {{ $role['icon'] }}"></i></span>
                        <span>
                            <span class="role-name">{{ $role['label'] }}</span>
                            <span class="role-desc">{{ $role['desc'] }}</span>
                        </span>
                        <i class="fas fa-chevron-right role-go"></i>
                    </a>
                @endforeach

            </div>
        </div>

    </div>
</body>

</html>