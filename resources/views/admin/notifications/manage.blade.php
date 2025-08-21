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
            <a class="nav-link" href="{{ route('admin.event.hub') }}">
                <i class="fa fa-bullhorn me-2"></i>Event Hub
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="{{ route('admin.notifications.manage') }}">
                <i class="fa fa-bell me-2"></i>Notifications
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
    </ul>

    <div class="sidebar-header mt-4">Forms</div>
    <ul class="nav flex-column sidebar-nav">
        <li class="nav-item">
            <a class="nav-link" href="#">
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
            <h1 class="h2">Notification & Communication</h1>
            <p class="text-muted">Automate confirmations, event reminders, and updates to all participants.</p>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title fw-bold">Send an Email Notification</h5>
            <form action="#" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="emailSubject" class="form-label">Subject</label>
                    <input type="text" class="form-control" id="emailSubject" name="subject" required>
                </div>
                <div class="mb-3">
                    <label for="emailBody" class="form-label">Message</label>
                    <textarea class="form-control" id="emailBody" name="body" rows="5" required></textarea>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="sendAll" name="send_all" checked>
                    <label class="form-check-label" for="sendAll">Send to all registered participants</label>
                </div>
                <button type="submit" class="btn btn-primary mt-2">Send Notification</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title fw-bold">Recent Sent Notifications</h5>
            <p class="text-muted">No notifications have been sent yet.</p>
        </div>
    </div>
@endsection
