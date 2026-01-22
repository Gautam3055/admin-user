<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">

    <div class="card shadow-sm" style="width:400px;">
        <div class="card-body">

            <form action="loginuser" method="post">
                @csrf
                @if ($errors->has('login'))
                        <div class="alert alert-danger text-center">
                            {{ $errors->first('login') }}
                        </div>
                    @endif
                <h4 class="text-center mb-4">Login</h4>

                <!-- Email -->
                <div class="mb-3">
                    <input type="text"
                           class="form-control"
                           name="email"
                           placeholder="Enter your email"
                           value="{{ old('email') }}">

                    @error('email')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <input type="password"
                           class="form-control"
                           name="password"
                           placeholder="Enter your password">
                    @error('password')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary w-100 mb-3">Login</button>

                <div class="text-center">
                    <span>Are you a new user?</span>
                    <a href="/register">Register</a>
                </div>

            </form>

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
