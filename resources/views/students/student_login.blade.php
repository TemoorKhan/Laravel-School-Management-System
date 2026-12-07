<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student | Log in</title>
    <base href="{{ asset('admincss') }}/" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&amp;display=fallback">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap">

    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">

    <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">

    <link rel="stylesheet" href="dist/css/adminlte.min2167.css?v=3.2.0">

    <style>
        :root {
            --navy: #12162b;
            --accent: #4252e0;
            --accent-dark: #3543c4;
            --ink: #1c2033;
            --muted: #6b7280;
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

        /* left panel: same dark navy as the panel sidebar */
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

        /* right panel: the form */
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

        .form-box label {
            font-weight: 600;
            font-size: .95rem;
            margin-bottom: .3rem;
        }

        .form-box .form-control {
            height: calc(2.5rem + 2px);
            border-radius: 6px;
        }

        .form-box .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 .2rem rgba(66, 82, 224, .2);
        }

        .form-box .btn-primary {
            background: var(--accent);
            border-color: var(--accent);
            height: calc(2.5rem + 2px);
            font-weight: 600;
            border-radius: 6px;
        }

        .form-box .btn-primary:hover,
        .form-box .btn-primary:focus {
            background: var(--accent-dark);
            border-color: var(--accent-dark);
        }

        .form-box .btn-primary:focus {
            box-shadow: 0 0 0 .2rem rgba(66, 82, 224, .35);
        }

        /* phones: the dark panel becomes a slim top bar */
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
    <div class="login-wrap">

        <div class="login-side">
            <div class="brand">
                <span class="brand-mark"><i class="fas fa-graduation-cap"></i></span>
                CampusCore
            </div>

            <div class="side-copy">
                <div class="side-title">Student portal</div>
                <p class="side-note">Sign in with your school email.</p>
            </div>

            <div class="side-foot">&copy; {{ date('Y') }} CampusCore School Management</div>
        </div>

        <div class="login-form-side">
            <div class="form-box">

                <h2>Sign in</h2>
                <p class="sub">Use your school email and password.</p>

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form action="{{ route('student.login') }}" method="post">
                    @csrf
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror" placeholder="Email">
                        @error('email')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password"
                            class="form-control @error('password') is-invalid @enderror" placeholder="Password">
                        @error('password')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="row align-items-center">
                        <div class="col-7">
                            <div class="icheck-primary">
                                <input type="checkbox" id="remember">
                                <label for="remember" style="font-weight: 400;">
                                    Remember Me
                                </label>
                            </div>
                        </div>
                        <div class="col-5">
                            <button type="submit" class="btn btn-primary btn-block">Login</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>

    </div>
    <script src="plugins/jquery/jquery.min.js"></script>
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="dist/js/adminlte.min2167.js?v=3.2.0"></script>
</body>

</html>