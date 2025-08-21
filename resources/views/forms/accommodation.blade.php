@extends('layouts.dashboard')

@section('sidebar')
    <h5 class="sidebar-header">User Portal</h5>
    <ul class="nav flex-column sidebar-nav">
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="{{ route('dashboard') }}">
                <i class="fa fa-tachometer-alt me-2"></i>My Dashboard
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
            <h1 class="h2">Accommodation Request Form</h1>
            <p class="text-secondary">Request accommodation for the Judiciary Sports Day event.</p>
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
                                <option value="Participant">Participant</option>
                                <option value="Non-Participant Staff">Non-Participant Staff</option>
                                <option value="Non-Staff">Non-Staff</option>
                            </select>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3" id="employeeIdField">
                            <label for="employeeId" class="form-label">Employee ID</label>
                            <input type="text" class="form-control" id="employeeId" name="employee_id" required>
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
                            <label for="accommodationType" class="form-label">Accommodation Type</label>
                            <select class="form-select" id="accommodationType" name="accommodation_type" required>
                                <option value="" selected disabled>Select accommodation type</option>
                                <option>Single Room</option>
                                <option>Shared Room</option>
                            </select>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="checkInDate" class="form-label">Check-In Date</label>
                            <input type="date" class="form-control" id="checkInDate" name="check_in_date" required>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="checkOutDate" class="form-label">Check-Out Date</label>
                            <input type="date" class="form-control" id="checkOutDate" name="check_out_date" required>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="specialRequirements" class="form-label">Special Requirements (Optional)</label>
                            <textarea class="form-control" id="specialRequirements" name="special_requirements" rows="3" placeholder="e.g., Accessibility needs, dietary preferences"></textarea>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="emergencyContact" class="form-label">Emergency Contact (Optional)</label>
                            <input type="text" class="form-control" id="emergencyContact" name="emergency_contact" placeholder="Name and phone number">
                            <span class="invalid-feedback"></span>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3">Submit Request</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('role');
            const employeeIdField = document.getElementById('employeeIdField');
            const employeeIdInput = document.getElementById('employeeId');

            // Initial state check for Employee ID field
            if (roleSelect.value === 'Non-Staff') {
                employeeIdField.style.display = 'none';
                employeeIdInput.removeAttribute('required');
            } else {
                employeeIdField.style.display = 'block';
                employeeIdInput.setAttribute('required', 'required');
            }

            roleSelect.addEventListener('change', function() {
                if (this.value === 'Non-Staff') {
                    employeeIdField.style.display = 'none';
                    employeeIdInput.removeAttribute('required');
                } else {
                    employeeIdField.style.display = 'block';
                    employeeIdInput.setAttribute('required', 'required');
                }
            });

            // Real-time validation
            const inputs = document.querySelectorAll('.form-control');

            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    let isValid = true;
                    let errorMessage = '';

                    switch (this.id) {
                        case 'fullName':
                            if (this.value.length < 3) {
                                isValid = false;
                                errorMessage = 'Full Name must be at least 3 characters.';
                            }
                            break;
                        case 'employeeId':
                            if (this.value.length > 0 && !this.value.startsWith('JUD')) {
                                isValid = false;
                                errorMessage = 'Employee ID must start with "JUD".';
                            }
                            break;
                        case 'contactEmail':
                            if (this.value.length > 0 && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value)) {
                                isValid = false;
                                errorMessage = 'Please enter a valid email address.';
                            }
                            break;
                        case 'contactPhone':
                            if (this.value.length > 0 && !/^\d{10,}$/.test(this.value)) {
                                isValid = false;
                                errorMessage = 'Please enter a valid phone number (at least 10 digits).';
                            }
                            break;
                        case 'checkInDate':
                        case 'checkOutDate':
                            // Add date-specific validation if needed
                            break;
                    }

                    if (!isValid) {
                        this.classList.add('is-invalid');
                        this.nextElementSibling.innerText = errorMessage;
                    } else {
                        this.classList.remove('is-invalid');
                        this.nextElementSibling.innerText = '';
                    }
                });
            });
        });
    </script>
@endsection
