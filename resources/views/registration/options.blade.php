@extends('layouts.dashboard')

@section('sidebar')
    <h5 class="sidebar-header">User Portal</h5>
    <ul class="nav flex-column sidebar-nav">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                <i class="fa fa-tachometer-alt me-2"></i>Dashboard & Reporting
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fa fa-users me-2"></i>View Team
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fa fa-calendar-alt me-2"></i>Match Schedule
            </a>
        </li>
    </ul>

    <div class="sidebar-header mt-4">Modules</div>
    <ul class="nav flex-column sidebar-nav">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('event.hub') }}">
                <i class="fa fa-bullhorn me-2"></i>Event Hub
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('archive.index') }}">
                <i class="fa fa-archive me-2"></i>Historical Archive
            </a>
        </li>
    </ul>

    <div class="sidebar-header mt-4">Forms</div>
    <ul class="nav flex-column sidebar-nav">
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="{{ route('registration.options') }}">
                <i class="fa fa-file me-2"></i>Registration Form
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fa fa-gavel me-2"></i>Disputes
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fa fa-bed me-2"></i>Accommodation Form
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fa fa-comments me-2"></i>Feedback Form
            </a>
        </li>
    </ul>
@endsection

@section('content')
    <div class="registration-options-container">
        <div class="row">
            <div class="col-12 mb-4">
                <h1 class="h2">Event Registration</h1>
                <p class="text-secondary">Please select your registration type below to get started.</p>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <a href="{{ route('registration.individual') }}" class="text-decoration-none">
                    <div class="card registration-card h-100 shadow-sm text-center py-4 bg-white">
                        <div class="card-body">
                            <i class="fas fa-user fa-4x mb-3"></i>
                            <h4 class="card-title fw-bold">Individual Registration</h4>
                            <p class="card-text text-dark">Register as a single participant for an event.</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('registration.team') }}" class="text-decoration-none">
                    <div class="card registration-card h-100 shadow-sm text-center py-4 bg-white">
                        <div class="card-body">
                            <i class="fas fa-users fa-4x mb-3"></i>
                            <h4 class="card-title fw-bold">Team Registration</h4>
                            <p class="card-text text-dark">Register an entire team for a sport.</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('registration.non-participant') }}" class="text-decoration-none">
                    <div class="card registration-card h-100 shadow-sm text-center py-4 bg-white">
                        <div class="card-body">
                            <i class="fas fa-walking fa-4x mb-3"></i>
                            <h4 class="card-title fw-bold">Non-Participant</h4>
                            <p class="card-text text-dark">Register to attend as a guest or official.</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
@endsection
