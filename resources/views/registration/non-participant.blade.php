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
            <h1 class="h2">Non-Participant Registration</h1>
            <p class="text-secondary">Register as a non-participant for event access.</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="#" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="fullName" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="fullName" name="full_name" required>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="" selected disabled>Select your role</option>
                                <option>Judiciary Staff</option>
                                <option>Volunteer</option>
                                <option>Spectator</option>
                                <option>Sponsor</option>
                                <option>Other</option>
                            </select>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3" id="employeeIdField" style="display: none;">
                            <label for="employeeId" class="form-label">Employee ID</label>
                            <input type="text" class="form-control" id="employeeId" name="employee_id">
                            <div class="form-text">Required for Judiciary Staff. Must start with "JUD".</div>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="contactEmail" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="contactEmail" name="email" required>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="contactPhone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="contactPhone" name="phone" required>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="purpose" class="form-label">Purpose of Attendance</label>
                            <textarea class="form-control" id="purpose" name="purpose" rows="3" required></textarea>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3 form-check">
                            <input class="form-check-input" type="checkbox" id="accommodationRequest" name="accommodation_request">
                            <label class="form-check-label" for="accommodationRequest">
                                Request Accommodation
                            </label>
                        </div>
                        <div class="mb-3 form-check">
                            <input class="form-check-input" type="checkbox" id="carpoolingRequest" name="carpooling_request">
                            <label class="form-check-label" for="carpoolingRequest">
                                Request Carpooling
                            </label>
                        </div>
                        <div class="mb-3">
                            <label for="emergencyContact" class="form-label">Emergency Contact (Optional)</label>
                            <input type="text" class="form-control" id="emergencyContact" name="emergency_contact" placeholder="Name and phone number">
                            <span class="invalid-feedback"></span>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3">Register</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fullNameInput = document.getElementById('fullName');
            const roleSelect = document.getElementById('role');
            const employeeIdField = document.getElementById('employeeIdField');
            const employeeIdInput = document.getElementById('employeeId');
            const contactEmailInput = document.getElementById('contactEmail');
            const contactPhoneInput = document.getElementById('contactPhone');
            const purposeTextarea = document.getElementById('purpose');

            // Helper function to show/hide validation feedback
            function showFeedback(element, message, isValid) {
                let feedbackSpan = element.parentNode.querySelector('.invalid-feedback');
                if (!feedbackSpan) {
                    const parent = element.closest('.mb-3');
                    if (parent) {
                        feedbackSpan = document.createElement('span');
                        feedbackSpan.className = 'invalid-feedback d-block';
                        parent.appendChild(feedbackSpan);
                    }
                }
                if (isValid) {
                    element.classList.remove('is-invalid');
                    if (feedbackSpan) feedbackSpan.innerText = '';
                } else {
                    element.classList.add('is-invalid');
                    if (feedbackSpan) feedbackSpan.innerText = message;
                }
            }

            // Role selection logic for Employee ID field
            roleSelect.addEventListener('change', function() {
                if (this.value === 'Judiciary Staff') {
                    employeeIdField.style.display = 'block';
                    employeeIdInput.setAttribute('required', 'required');
                } else {
                    employeeIdField.style.display = 'none';
                    employeeIdInput.removeAttribute('required');
                    employeeIdInput.value = '';
                    showFeedback(employeeIdInput, '', true); // Clear any previous feedback
                }
            });

            // Real-time validation for input fields
            fullNameInput.addEventListener('input', function() {
                const isValid = this.value.length >= 3;
                showFeedback(this, 'Full Name must be at least 3 characters.', isValid);
            });

            employeeIdInput.addEventListener('input', function() {
                const isValid = this.value.startsWith('JUD');
                showFeedback(this, 'Employee ID must start with "JUD".', isValid);
            });

            contactEmailInput.addEventListener('input', function() {
                const isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value);
                showFeedback(this, 'Please enter a valid email address.', isValid);
            });

            contactPhoneInput.addEventListener('input', function() {
                const isValid = /^\d{10,}$/.test(this.value);
                showFeedback(this, 'Please enter a valid phone number (at least 10 digits).', isValid);
            });

            purposeTextarea.addEventListener('input', function() {
                const isValid = this.value.length >= 10;
                showFeedback(this, 'Purpose of Attendance must be at least 10 characters.', isValid);
            });

            // Optional fields can have simple validation if needed, but are not required
        });
    </script>
@endsection
