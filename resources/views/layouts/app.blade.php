<!DOCTYPE html>
<html>
<head>
    <title>SolTech Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap + Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
    body {
        margin: 0;
        background: #f8f9fa;
        overflow-x: hidden;
    }

    /* Sidebar */
    .sidebar {
        width: 250px;
        height: 100vh;
        position: fixed;
        background: #212529;
        color: white;
        padding-top: 20px;
        transition: all 0.3s ease;
        z-index: 1000;
    }

    .sidebar h4 {
        text-align: center;
        margin-bottom: 30px;
        font-weight: bold;
    }

    .sidebar a {
        display: block;
        color: white;
        padding: 14px 20px;
        text-decoration: none;
        font-size: 15px;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background: #0d6efd;
    }

    /* Desktop Collapse */
    .sidebar.collapsed {
        width: 80px;
    }

    .sidebar.collapsed h4,
    .sidebar.collapsed .menu-text {
        display: none;
    }

    /* Main content */
    .content {
        margin-left: 250px;
        width: calc(100% - 250px);
        padding: 20px;
        min-height: 100vh;
        box-sizing: border-box;
        transition: all 0.3s ease;
    }

    .content.expanded {
        margin-left: 80px;
        width: calc(100% - 80px);
    }

    /* Navbar */
    .navbar-custom {
        background: white;
        padding: 15px 20px;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }

    .toggle-btn {
        display: inline-block;
    }

    /* Footer */
    footer {
        padding: 15px 0;
        background: #f1f1f1;
        border-top: 1px solid #ddd;
        font-size: 14px;
        text-align: center;
        margin-top: 40px;
    }

    /* Mobile */
    @media (max-width: 768px) {
        .sidebar {
            margin-left: -250px;
        }

        .sidebar.show {
            margin-left: 0;
        }

        .content {
            margin-left: 0;
            width: 100%;
            padding: 15px;
        }

        .content.expanded {
            margin-left: 0;
            width: 100%;
        }

        footer {
            left: 0;
            width: 100%;
        }
    }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <h4>SolTech Solutions</h4>

        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-people me-2"></i>
            <span class="menu-text">Dashboard</span>
        </a>

        <a href="{{ route('employees.index') }}" class="{{ request()->routeIs('employees.*') ? 'active' : '' }}">
            <i class="bi bi-people me-2"></i>
            <span class="menu-text">Employees</span>
        </a>

        <a href="{{ route('attendance.index') }}" class="{{ request()->routeIs('attendance.*') ? 'active' : '' }}">
    <i class="bi bi-calendar-check me-2"></i> 
    <span class="menu-text">Attendance</span>
</a>

        <a href="{{ route('salary.index') }}" class="{{ request()->routeIs('salary.*') ? 'active' : '' }}">
            <i class="bi bi-cash-stack me-2"></i> 
            <span class="menu-text">Salary</span>
        </a>

        <li>
    <a href="{{ route('advances.index') }}">Advance Salary</a>
</li>

        <a href="#">
            <i class="bi bi-person-gear me-2"></i>
            <span class="menu-text">Users</span>
        </a>

        <a href="#">
            <i class="bi bi-file-earmark-bar-graph me-2"></i>
            <span class="menu-text">Reports</span>
        </a>
    </div>

    <!-- Main Content -->
    <div class="content">

        <!-- Navbar -->
        <div class="navbar-custom d-flex justify-content-between align-items-center">
            <div>
                <button class="btn btn-outline-dark toggle-btn" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <span class="ms-2 fw-bold">SolTech Management System</span>
            </div>

            <div>
                <i class="bi bi-person-circle me-2"></i>
                Welcome {{ Auth::user()->name ?? 'Admin' }}
            </div>
        </div>

        @yield('content')

        <!-- Footer -->
        <footer>
            &copy; {{ date('Y') }} SOLTECH SOLUTIONS. All rights reserved. Developed by Jacob Shaw
        </footer>

    </div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('collapsed');
    document.querySelector('.content').classList.toggle('expanded');
}
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@yield('scripts')

<!-- Toast Notification -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 2000;">
    <div id="successToast" class="toast align-items-center text-bg-success border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage">
                Success Message
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

</body>
</html>