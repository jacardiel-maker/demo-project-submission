<!DOCTYPE html>
<html>
<head>
    <title>Create Staff + Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card shadow p-4" style="width: 500px;">
    <h3 class="text-center mb-3">Create Staff & Account</h3>

    <!-- Alerts -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <strong>{{ session('success') }}</strong><br>
            Staff ID: {{ session('StaffID') }}<br>
            Account ID: {{ session('AccountID') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ url('/registerUser') }}" method="post">
        @csrf

        <!-- STAFF INFORMATION -->
        <h5 class="text-primary">🧑 Staff Information</h5>
        <hr>

        <div class="mb-3">
            <label>Staff ID (leave empty to create new staff)</label>
            <input type="number" name="StaffID" class="form-control" placeholder="Enter Staff ID if existing">
        </div>

        <div class="mb-3">
            <label>Full Name (required if creating new staff)</label>
            <input type="text" name="Name" class="form-control" placeholder="Enter full name">
        </div>

        <!-- ACCOUNT CREDENTIALS -->
        <h5 class="text-primary mt-3">🔐 Account Credentials</h5>
        <hr>

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="Username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="Password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Role</label>
            <select name="Role" class="form-select" required>
                <option selected disabled>Select Role</option>
                <option value="Admin">Admin</option>
                <option value="Reception">Reception</option>
                <option value="Security">Security</option>
            </select>
        </div>

        <button class="btn btn-success w-100">Create Account</button>

        <div class="text-center mt-3">
            <a href="{{ url('/login') }}">Already have an account?</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
