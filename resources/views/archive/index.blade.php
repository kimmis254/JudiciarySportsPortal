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
    <div class="row">
        <div class="col-12 mb-4">
            <h1 class="h2">Historical Archive</h1>
            <p class="text-muted">Browse and download records from past events.</p>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title fw-bold">Search the Archive</h5>
            <form action="{{ route('archive.index') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="searchYear" class="form-label">Year</label>
                    <input type="number" class="form-control" id="searchYear" name="year" placeholder="e.g., 2023">
                </div>
                <div class="col-md-4">
                    <label for="searchSport" class="form-label">Sport</label>
                    <input type="text" class="form-control" id="searchSport" name="sport" placeholder="e.g., Football">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title fw-bold">Recent Uploads</h5>
            <ul class="list-group list-group-flush mt-3">
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>Football Winners - 2023</span>
                    <a href="#" class="btn btn-sm btn-secondary"><i class="fa fa-download me-1"></i>Download</a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>Basketball Highlights - 2022</span>
                    <a href="#" class="btn btn-sm btn-secondary"><i class="fa fa-download me-1"></i>Download</a>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>Participation List - 2024</span>
                    <a href="#" class="btn btn-sm btn-secondary"><i class="fa fa-download me-1"></i>Download</a>
                </li>
            </ul>
        </div>
    </div>
@endsection
