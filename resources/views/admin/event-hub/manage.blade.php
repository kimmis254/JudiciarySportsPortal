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
            <a class="nav-link" href="{{ route('admin.archive.manage') }}">
                <i class="fa fa-archive me-2"></i>Manage Archives
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="{{ route('admin.event.hub') }}">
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
            <h1 class="h2 animate__animated animate__fadeInDown fw-bold text-primary">Manage Event Hub</h1>
            <p class="lead animate__animated animate__fadeIn text-secondary">
                Update event details, upload resources, and track accommodation.
            </p>
        </div>
    </div>


    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title fw-bold">Event Updates & Resources</h5>
            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="updateTitle" class="form-label">Update Title</label>
                    <input type="text" class="form-control" id="updateTitle" name="update_title" placeholder="e.g., Match Delayed">
                </div>
                <div class="mb-3">
                    <label for="updateDetails" class="form-label">Details</label>
                    <textarea class="form-control" id="updateDetails" name="update_details" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label for="resourceFile" class="form-label">Upload Resource/File</label>
                    <input type="file" class="form-control" id="resourceFile" name="resource_file">
                </div>
                <button type="submit" class="btn btn-primary">Post Update/Resource</button>
            </form>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Accommodation Allocation</h5>
                    <p>Manage and track accommodation requests and assignments.</p>
                    <a href="#" class="btn btn-primary">Go to Management</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Certificate Generation</h5>
                    <p>Generate and manage certificates for all participants.</p>
                    <a href="#" class="btn btn-primary">Generate Certificates</a>
                </div>
            </div>
        </div>
    </div>
@endsection
