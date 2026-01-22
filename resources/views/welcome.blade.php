<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body>

    <div class="container mt-5" style="width: 400px;">

        <!-- Title -->
        <h1 class="text-center mb-4">Welcome Page</h1>

        <!-- User Section -->
        <div class="card mb-3">
            <div class="card-body text-center">
                <h3 class="card-title">User</h3>
                <a class="btn btn-primary me-2" href="{{ url('register') }}">Register User</a>
                <a class="btn btn-success" href="{{ url('loginuser') }}">Login User</a>
            </div>
        </div>

        <!-- Admin Section -->
        <div class="card">
            <div class="card-body text-center">
                <h3 class="card-title">Admin</h3>
                <a class="btn btn-primary me-2" href="{{ url('registeradmin') }}">Register Admin</a>
                <a class="btn btn-success" href="{{ url('loginadmin') }}">Login Admin</a>
            </div>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
