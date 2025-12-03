<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Visitor Log System Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    html, body {
        height: 100%;
        margin: 0;
        overflow-x: hidden;
    }
    body {
        display: flex;
        flex-direction: row;
    }

    /* Sidebar */
    .sidebar {
        flex: 0 0 200px;
        background: #0b5ed7;
        color: white;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 20px;
        box-sizing: border-box;
        overflow-y: auto;
    }
    .sidebar h5 {
        text-align: center;
        margin-bottom: 20px;
    }
    .nav-link {
        display: block;
        color: white;
        text-decoration: none;
        padding: 10px 15px;
        font-size: 16px;
        margin-bottom: 2px;
        border-radius: 5px;
    }
    .nav-link:hover, .nav-link.active {
        background: #084298;
    }
    .sidebar-bottom {
        margin-top: 20px;
    }

    /* Content */
    .content {
        flex: 1;
        padding: 20px;
    }

    /* Responsive for mobile */
    @media (max-width: 768px) {
        body {
            flex-direction: column;
        }
        .sidebar {
            width: 100%;
            min-height: auto;
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: space-between;
        }
        .sidebar h5 {
            width: 100%;
        }
        .sidebar-bottom {
            width: 100%;
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }
    }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div>
        <h5>Visitor Log System</h5>

        <ul class="nav flex-column p-0">
            <li><a href="/dashboard" class="nav-link">🏠 Dashboard</a></li>

            @php
                $role = session('Role');
            @endphp

            @if($role == 'Reception' || $role == 'Admin')
                <li class="mt-2 text-uppercase small text-white-50">Reception</li>
                <li><a href="/add" class="nav-link">👤 Add Visitor</a></li>
                <li><a href="/view" class="nav-link">📄 Visitor List</a></li>
                <li><a href="/viewPerson" class="nav-link">🏢 Person Being Visited</a></li>
            @endif

            @if($role == 'Security' || $role == 'Admin')
                <li class="mt-2 text-uppercase small text-white-50">Security</li>
                <li><a href="/viewDiscrepancy" class="nav-link">⚠️ Flagged Discrepancies</a></li>
            @endif

            {{-- Show Visitor Records once if role is Reception, Security, or Admin --}}
            @if($role == 'Reception' || $role == 'Security' || $role == 'Admin')
                <li><a href="/viewRecord" class="nav-link">📄 Visitor Records</a></li>
            @endif

            @if($role == 'Reception' || $role == 'Admin')
                <li><a href="/viewLog" class="nav-link">🕒 Visitor Logs</a></li>
            @endif

            @if($role == 'Admin')
                <li class="mt-2 text-uppercase small text-white-50">Admin</li>
                <li><a href="/viewAccount" class="nav-link">🔐 User Accounts</a></li>
                <li><a href="/viewSetting" class="nav-link">⚙️ System Settings</a></li>
                <li><a href="/viewStaff" class="nav-link">🧑‍💼 Staff</a></li>
            @endif
        </ul>

    </div>

    <div class="sidebar-bottom">
        <!-- Logout link triggers modal -->
        <a href="#" class="nav-link text-danger" data-bs-toggle="modal" data-bs-target="#logoutModal">🚪 Logout</a>
    </div>
</div>

<!-- Main content -->
<div class="content">
    @yield('content')
</div>

<!-- Logout Confirmation Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to log out?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
        <a href="/logout" class="btn btn-danger">Yes</a>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS (for modal functionality) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
