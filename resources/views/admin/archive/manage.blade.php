@extends('layouts.dashboard')

@section('sidebar')
    <h5 class="sidebar-header">Admin Panel</h5>
    <ul class="nav flex-column sidebar-nav">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                <i class="fa fa-tachometer-alt me-2"></i>Dashboard & Reporting
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="{{ route('admin.archive.manage') }}">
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
                <i class="fa-solid fa-image"></i>Photo Gallery
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.notifications.manage') }}">
                <i class="fa fa-bell me-2"></i>Notifications
            </a>
        </li>

    </ul>
@endsection

@section('content')
    <div class="row">
        <div class="col-12 mb-5">
            <h1 class="h2 animate__animated animate__fadeInDown fw-bold text-primary">Manage Historical Archive</h1>
            <p class="lead animate__animated animate__fadeIn text-secondary">
                Upload, categorize, and manage all archive records with ease.
            </p>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title fw-bold">Upload New Record</h5>
            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="recordTitle" class="form-label">Title</label>
                    <input type="text" class="form-control" id="recordTitle" name="title" required>
                </div>
                <div class="mb-3">
                    <label for="recordFile" class="form-label">File (Photo, Video, PDF)</label>
                    <input type="file" class="form-control" id="recordFile" name="file" required>
                </div>
                <div class="mb-3">
                    <label for="recordYear" class="form-label">Year</label>
                    <input type="number" class="form-control" id="recordYear" name="year" required>
                </div>
                <div class="mb-3">
                    <label for="recordSport" class="form-label">Sport</label>
                    <input type="text" class="form-control" id="recordSport" name="sport">
                </div>
                <button type="submit" class="btn btn-primary mt-2">Upload Record</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title fw-bold">Existing Records</h5>
        </div>
    </div>
@endsection
