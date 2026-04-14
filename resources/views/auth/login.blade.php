<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body {
            background: #f4f6f9;
        }
        .login-box {
            height: 100vh;
        }
        .left-side {
            background: linear-gradient(135deg, #4e73df, #224abe);
            color: white;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row login-box">

       
        <div class="col-md-6 d-flex align-items-center justify-content-center left-side">
            <div class="text-center p-5">
                <h2 class="fw-bold mb-3">Task Manager</h2>
                <p>Manage your daily tasks easily and efficiently.</p>

                <a href="{{ route('register') }}" class="btn btn-light mt-3">
                    Create Account
                </a>
            </div>
        </div>

        <div class="col-md-6 d-flex align-items-center justify-content-center">

            <div class="card shadow p-4" style="width:400px; border-radius:10px;">

                <h4 class="mb-3 text-center">Login</h4>

               
                @if(session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>

                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                   
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>

                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" class="form-check-input">
                        <label class="form-check-label">Remember Me</label>
                    </div>

                   
                    <div class="d-flex justify-content-between align-items-center">

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="small">
                                Forgot Password?
                            </a>
                        @endif

                        <button class="btn btn-primary">
                            Login
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
</div>

</body>
</html>