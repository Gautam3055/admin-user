{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>

<form action="register" method="post">
    @csrf

    <span>Register</span><br><br>

    <!-- Name -->
    <input type="text" name="name" placeholder="Enter your name" value="{{ old('name') }}">
    @error('name')
        <div style="color:red">{{ $message }}</div>
    @enderror
    <br><br>

    <!-- Email -->
    <input type="text" name="email" placeholder="Enter your email" value="{{ old('email') }}">
    @error('email')
        <div style="color:red">{{ $message }}</div>
    @enderror
    <br><br>

    <!-- Password -->
    <input type="password" name="password" placeholder="Enter your password">
    @error('password')
        <div style="color:red">{{ $message }}</div>
    @enderror
    <br><br>

    <button>Register</button>
    <br><br>

    <span>Have you already an account?</span>
    <a href="/loginuser">Login user</a>

</form>

</body>
</html>--}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">

    <div class="card shadow-sm" style="width: 400px;">
        <div class="card-body">

            <form action="register" method="post">
                @csrf

                <h4 class="text-center mb-4">Register</h4>

                <!-- Name -->
                <div class="mb-3">
                    <input type="text"
                           class="form-control"
                           name="name"
                           placeholder="Enter your name"
                           value="{{ old('name') }}">

                    @error('name')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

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

                <button class="btn btn-primary w-100 mb-3">Register</button>

                <div class="text-center">
                    <span>Have you already an account?</span>
                    <a href="/loginuser">Login user</a>
                </div>

            </form>

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
