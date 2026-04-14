<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body {
            background: #f4f6f9;
        }
        .register-box {
            height: 100vh;
        }
        .left-side {
            background: linear-gradient(135deg, #1cc88a, #17a673);
            color: white;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row register-box">

        <!-- LEFT SIDE -->
        <div class="col-md-6 d-flex align-items-center justify-content-center left-side">
            <div class="text-center p-5">
                <h2 class="fw-bold mb-3">Task Manager</h2>
                <p>Create your account and start managing tasks easily.</p>

                <a href="{{ route('login') }}" class="btn btn-light mt-3">
                    Login Here
                </a>
            </div>
        </div>

        <!-- RIGHT SIDE -->
        <div class="col-md-6 d-flex align-items-center justify-content-center">

            <div class="card shadow p-4" style="width:420px; border-radius:10px;">

                <h4 class="mb-3 text-center">Register</h4>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Name -->
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>

                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>

                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>

                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-3">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>

                        @error('password_confirmation')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-between align-items-center mt-3">

                        <a href="{{ route('login') }}" class="small">
                            Already registered?
                        </a>

                        <button class="btn btn-success">
                            Register
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
</div>

</body>
</html>