@extends('layouts.dashboard')

@section('sidebar')
    <h5 class="sidebar-header">Admin Panel</h5>
    <ul class="nav flex-column sidebar-nav">
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="{{ route('admin.dashboard') }}">
                <i class="fa fa-tachometer-alt me-2"></i>Dashboard & Reporting
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.archive.manage') }}">
                <i class="fa fa-archive me-2"></i>Manage Archives
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.event.hub') }}">
                <i class="fa fa-bullhorn me-2"></i>Event Hub
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fa fa-users me-2"></i>Manage Users
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fa fa-futbol me-2"></i>Manage Teams
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fa fa-newspaper me-2"></i>Post News
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fa-solid fa-image"></i> Photo Gallery
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.notifications.manage') }}">
                <i class="fa fa-bell me-2"></i>Notifications
            </a>
        </li>
    </ul>
    <div class="sidebar-header mt-4">Forms</div>
    <ul class="nav flex-column sidebar-nav">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('registration.options') }}">
                <i class="fa fa-file me-2"></i>Registration Form
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('forms.disputes') }}">
                <i class="fa fa-gavel me-2"></i>Disputes
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('forms.accommodation') }}">
                <i class="fa fa-bed me-2"></i>Accommodation Form
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('forms.feedback') }}">
                <i class="fa fa-comments me-2"></i>Feedback Form
            </a>
        </li>
    </ul>
@endsection

@section('content')
    <div class="row mb-5">
        <div class="col-12">
            <h1 class="h2 animate__animated animate__fadeInDown fw-bold text-primary">Admin Dashboard</h1>
            <p class="lead animate__animated animate__fadeIn text-secondary">
                Monitor registrations, approvals, and event progress with a centralized hub.
            </p>
        </div>
    </div>

    <div class="row g-4 animate__animated animate__fadeInUp">
        <div class="col-md-4">
            <div class="card text-white shadow-sm h-100 bg-success animate__animated animate__pulse animate__infinite" style="--animate-duration: 2s;">
                <div class="card-body py-4">
                    <h5 class="card-title fw-bold">Total Registrations</h5>
                    <p class="h1 fw-bold">350</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white shadow-sm h-100 bg-info animate__animated animate__pulse animate__infinite animate__delay-1s" style="--animate-duration: 2s;">
                <div class="card-body py-4">
                    <h5 class="card-title fw-bold">Pending Approvals</h5>
                    <p class="h1 fw-bold">25</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-dark shadow-sm h-100 bg-warning animate__animated animate__pulse animate__infinite animate__delay-2s" style="--animate-duration: 2s;">
                <div class="card-body py-4">
                    <h5 class="card-title fw-bold">Registered Teams</h5>
                    <p class="h1 fw-bold">30</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-5 shadow-sm animate__animated animate__fadeInUp animate__delay-3s">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="tracking-tab" data-bs-toggle="tab" href="#tracking" role="tab">Participant Tracking</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="approvals-tab" data-bs-toggle="tab" href="#approvals" role="tab">Approval Management</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="reports-tab" data-bs-toggle="tab" href="#reports" role="tab">Exportable Reports</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="tracking" role="tabpanel">
                    <h5 class="card-title">Real-time Participant Tracking</h5>
                    <p>Monitor real-time participation by sport and department.</p>
                </div>
                <div class="tab-pane fade" id="approvals" role="tabpanel">
                    <h5 class="card-title">Approval/Rejection Management</h5>
                    <p>Approve or reject participant and team registrations.</p>
                </div>
                <div class="tab-pane fade" id="reports" role="tabpanel">
                    <h5 class="card-title">Exportable Reports</h5>
                    <p>Generate and export reports in various formats.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
