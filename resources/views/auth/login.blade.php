<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card shadow p-4" style="width: 380px;">
    <h3 class="text-center mb-3">Visitor Log System</h3>
    <h5 class="text-center">Login</h5>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ url('/loginUser') }}" method="post">
        @csrf

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="Username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="Password" class="form-control" required>
        </div>

        <button class="btn btn-primary w-100">Login</button>

        <div class="text-center mt-3">
            <a href="{{ url('/register') }}">Create an account</a>
        </div>
    </form>
</div>

</body>
</html>
