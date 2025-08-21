<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Judiciary of Kenya - Sports Portal Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        /* --------------------
           Primary Color Palette
           -------------------- */
        :root {
            --primary-color: #004423; /* Deep Forest Green */
            --accent-color: #FFD700; /* Gold */
            --background-color: #f0f2f5;
            --sidebar-color: #00301a; /* A darker green for the sidebar */
            --text-color-light: #fff;
            --text-color-dark: #212529;
        }

        /* --------------------
           Global Styling
           -------------------- */
        body {
            font-family: Arial, sans-serif;
            background-color: var(--background-color);
            min-height: 100vh;
        }

        /* --------------------
           Top Navigation Bar
           -------------------- */
        .navbar {
            background-color: var(--primary-color);
            border-bottom: 3px solid var(--accent-color);
            padding: 0.75rem 1.5rem;
            z-index: 1030;
            position: fixed;
            width: 100%;
            top: 0;
        }

        /* Logo and Title */
        .navbar-brand {
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.3s ease-in-out;
        }
        .navbar-brand:hover {
            transform: scale(1.02);
        }
        .navbar-brand img {
            width: 50px;
            height: 50px;
            margin-right: 1rem;
            object-fit: contain;
        }
        .navbar-brand .logo-title {
            color: var(--text-color-light);
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 1.5rem;
            line-height: 1.2;
        }
        .navbar-brand .logo-subtitle {
            color: var(--accent-color);
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
            line-height: 1.2;
        }

        /* Central Navigation Links */
        .top-nav-links .nav-link {
            color: var(--text-color-light);
            padding: 0.5rem 1rem;
            border: 1px solid transparent;
            border-radius: 5px;
            transition: all 0.2s ease-in-out;
            margin: 0 0.25rem;
            display: flex;
            align-items: center;
        }
        .top-nav-links .nav-link:hover {
            border-color: var(--accent-color);
            background-color: rgba(255, 215, 0, 0.1);
        }

        /* Profile, Bell, Logout Section */
        .right-icons .nav-item {
            margin-left: 0.5rem;
        }
        .notification-btn, .profile-btn {
            background-color: transparent;
            border: none;
            color: var(--text-color-light);
            font-size: 1.25rem;
            padding: 0.5rem 0.75rem;
            cursor: pointer;
            transition: color 0.2s ease-in-out;
        }
        .notification-btn:hover, .profile-btn:hover {
            color: var(--accent-color);
        }
        .logout-btn {
            background-color: #dc3545 !important;
            border-color: #dc3545 !important;
            color: #fff !important;
            font-weight: bold;
            border-radius: 5px;
            padding: 8px 16px;
            transition: all 0.2s ease-in-out;
        }
        .logout-btn:hover {
            background-color: #c82333 !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        /* Dropdown Menu */
        .dropdown-menu {
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .dropdown-item {
            color: var(--primary-color);
            transition: all 0.2s ease-in-out;
        }
        .dropdown-item:hover {
            background-color: var(--background-color);
            color: var(--accent-color);
        }

        /* --------------------
           Sidebar Styling
           -------------------- */
        .sidebar {
            background-color: var(--sidebar-color);
            color: #fff;
            padding: 2.5rem 1.5rem;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }
        .sidebar-header {
            color: var(--accent-color);
            font-weight: bold;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .sidebar-nav .nav-link {
            color: #fff;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 0.75rem;
            transition: all 0.2s ease-in-out;
            display: flex;
            align-items: center;
        }
        .sidebar-nav .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        .sidebar-nav .nav-link.active {
            background-color: var(--accent-color);
            color: var(--primary-color) !important;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        /* --------------------
           Content Area
           -------------------- */
        .content {
            padding: 3.5rem;
            margin-left: 16.66667%; /* Offset for the fixed sidebar */
            padding-top: 90px;
        }

        /* Mobile adjustments */
        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                height: auto;
                top: 0;
                padding: 1.5rem;
            }
            .content {
                margin-left: 0;
                padding: 2rem 1rem;
            }
            .navbar-nav {
                flex-direction: row;
                justify-content: center;
                flex-wrap: wrap;
            }
            .navbar-nav .nav-item {
                margin: 0.25rem;
            }
            .navbar-nav:not(.right-icons) {
                justify-content: space-between;
                width: 100%;
            }
        }

        /* --------------------
           Admin Dashboard Specific
           -------------------- */

        /* Card Gradients for Key Metrics */
        .bg-gradient-success {
            background: linear-gradient(45deg, #28a745, #218838) !important;
        }
        .bg-gradient-info {
            background: linear-gradient(45deg, #17a2b8, #138496) !important;
        }
        .bg-gradient-warning {
            background: linear-gradient(45deg, #ffc107, #d39e00) !important;
        }

        .card.bg-gradient-success, .card.bg-gradient-info, .card.bg-gradient-warning {
            border: none;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }
        .card.bg-gradient-success:hover, .card.bg-gradient-info:hover, .card.bg-gradient-warning:hover {
            transform: translateY(-5px);
            box-shadow: 0 1rem 3rem rgba(0,0,0,.175) !important;
        }

        .card.shadow-sm {
            box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,.075) !important;
        }

        /* Tabbed Reporting Module */
        .card-header.bg-white {
            background-color: #fff !important;
            border-bottom: 2px solid #eee;
        }
        .nav-tabs .nav-link {
            color: var(--primary-color) !important;
            border: none;
            border-bottom: 3px solid transparent;
            transition: all 0.2s ease-in-out;
            font-weight: bold;
        }
        .nav-tabs .nav-link:hover {
            border-color: var(--accent-color);
        }
        .nav-tabs .nav-link.active {
            background-color: transparent !important;
            color: var(--accent-color) !important;
            border-bottom: 3px solid var(--accent-color);
        }
        .card-body.bg-light {
            background-color: #f8f9fa !important;
            border-radius: 0 0 1rem 1rem;
        }

        /* Animations */
        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.02);
            }
            100% {
                transform: scale(1);
            }
        }
        .animate__pulse {
            animation-name: pulse;
            animation-duration: 2s;
            animation-iteration-count: infinite;
        }
        .archive-upload-card {
            border-radius: 10px;
            border: 1px solid #ddd;
        }
        .archive-upload-card .card-body {
            padding: 2.5rem;
        }
        .form-label {
            font-weight: 600;
            color: var(--primary-color);
        }
        .form-control {
            border-radius: 8px;
            border: 2px solid #ddd;
            padding: 0.75rem 1rem;
            transition: all 0.2s ease-in-out;
        }
        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.25rem rgba(255, 215, 0, 0.25);
            outline: none;
        }
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: #fff;
            font-weight: bold;
            padding: 0.75rem 1.5rem;
            border-radius: 5px;
            transition: all 0.2s ease-in-out;
        }
        .btn-primary:hover {
            background-color: var(--sidebar-color);
            border-color: var(--sidebar-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .existing-records-card {
            border-radius: 10px;
        }
        .existing-records-card .card-body {
            padding: 2rem;
        }
        .list-group-item {
            background-color: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            padding: 1rem 1.5rem;
            border: 1px solid #e9ecef;
        }
        .registration-options-container {
            padding: 2rem 0;
        }
        .registration-options-container h1 {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        .registration-options-container p {
            font-size: 1.1rem;
            color: var(--text-color-dark);
        }
        .card.registration-card {
            border: 2px solid var(--primary-color);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }
        .card.registration-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        .card.registration-card .card-body {
            padding: 2rem;
        }
        .card.registration-card .card-title {
            color: var(--primary-color);
            font-size: 1.5rem;
            font-weight: bold;
        }
        .card.registration-card .card-text {
            color: var(--text-color-dark);
        }
        .card.registration-card i {
            color: var(--primary-color);
            transition: color 0.3s ease-in-out;
        }
        .card.registration-card:hover i {
            color: var(--accent-color);
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <img src="{{ asset('images/judiciary-logo.png') }}" alt="Judiciary Logo">
            <div class="d-flex flex-column">
                <span class="logo-title">Judiciary Sports</span>
                <span class="logo-subtitle">Portal</span>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 top-nav-links">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('registration.options') }}"><i class="fa fa-file me-2"></i>Registration Form</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('forms.disputes') }}"><i class="fa fa-gavel me-2"></i>Disputes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('forms.accommodation') }}"><i class="fa fa-bed me-2"></i>Accommodation Form</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('forms.feedback') }}"><i class="fa fa-comments me-2"></i>Feedback Form</a>
                </li>
            </ul>
            <ul class="navbar-nav right-icons">
                <li class="nav-item">
                    <button class="nav-link notification-btn">
                        <i class="fa fa-bell"></i>
                    </button>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link profile-btn dropdown-toggle" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-user-circle"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                        <li><a class="dropdown-item" href="#">My Profile</a></li>
                        <li><a class="dropdown-item" href="#">Edit Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#">Settings</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link logout-btn" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fa fa-sign-out-alt me-2"></i>Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar d-none d-md-block">
            @yield('sidebar')
        </div>

        <main class="col-md-10 ms-sm-auto px-md-4 content">
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
