<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin | Login</title>
    <base href="{{ asset('admincss') }}/" />

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min2167.css?v=3.2.0">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f5f9;
        }

        .login-box {
            width: 390px;
        }

        .login-card {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            font-size: 1.6rem;
            font-weight: 700;
            color: #1e293b;
        }

        .brand-logo i {
            width: 42px;
            height: 42px;
            background: #2563eb;
            color: #fff;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-right: 10px;
        }

        .brand-logo span {
            color: #2563eb;
        }

        .input-group .form-control {
            height: 44px;
            border: 1.5px solid #e2e8f0;
            border-right: 0;
            border-radius: 8px 0 0 8px;
        }

        .input-group .form-control:focus {
            border-color: #2563eb;
            box-shadow: none;
        }

        .input-group-text {
            background: #fff;
            border: 1.5px solid #e2e8f0;
            border-left: 0;
            border-radius: 0 8px 8px 0;
            color: #94a3b8;
        }

        .is-invalid .form-control,
        .is-invalid .input-group-text {
            border-color: #dc2626;
        }

        .btn-login {
            background: #2563eb;
            border: 0;
            border-radius: 8px;
            height: 44px;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body class="hold-transition login-page">

    <div class="login-box">
        <div class="card login-card p-3">
            <div class="card-body">
                <div class="text-center mb-2">
                    <a href="#" class="brand-logo">
                        <i class="fas fa-graduation-cap"></i>
                        Campus<span>Core</span>
                    </a>
                </div>
                <p class="text-center text-muted mb-4">Sign in to your admin account</p>

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
                        {{ session('error') }}
                        <button type="button" class="close py-2" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <form action="{{ route('admin.authenticate') }}" method="post">
                    @csrf

                    <div class="mb-3">
                        <div class="input-group @error('email') is-invalid @enderror">
                            <input type="email" name="email" class="form-control" placeholder="Email"
                                value="{{ old('email') }}" required autofocus>
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            </div>
                        </div>
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="input-group @error('password') is-invalid @enderror">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            </div>
                        </div>
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label text-muted" for="remember">Remember me</label>
                        </div>
                        <a href="#" class="text-muted small">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-login">Sign In</button>
                </form>
            </div>
        </div>

        <p class="text-center text-muted small mt-3">&copy; {{ date('Y') }} CampusCore School Management</p>
    </div>

    <script src="plugins/jquery/jquery.min.js"></script>
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>
