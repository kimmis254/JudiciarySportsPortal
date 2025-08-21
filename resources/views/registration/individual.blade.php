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
            <h1 class="h2">Individual Participant Registration</h1>
            <p class="text-secondary">Register as a Judiciary employee for a sports event.</p>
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
                            <label for="employeeId" class="form-label">Employee ID</label>
                            <input type="text" class="form-control" id="employeeId" name="employee_id" required>
                            <div class="form-text">Must start with "JUD"</div>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="department" class="form-label">Department / Court Station</label>
                            <input type="text" class="form-control" id="department" name="department" required>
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
                            <label for="sports" class="form-label">Sport(s) Selection</label>
                            <div id="sports-checkbox-group">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="sports[]" id="sportsFootball" value="Football">
                                    <label class="form-check-label" for="sportsFootball">Football</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="sports[]" id="sportsVolleyball" value="Volleyball">
                                    <label class="form-check-label" for="sportsVolleyball">Volleyball</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="sports[]" id="sportsBasketball" value="Basketball">
                                    <label class="form-check-label" for="sportsBasketball">Basketball</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="sports[]" id="sportsNetball" value="Netball">
                                    <label class="form-check-label" for="sportsNetball">Netball</label>
                                </div>
                            </div>
                            <div class="form-text">You may select a minimum of 1 and a maximum of 3 sports.</div>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="tshirtSize" class="form-label">T-shirt Size</label>
                            <select class="form-select" id="tshirtSize" name="tshirt_size" required>
                                <option value="" selected disabled>Select a size</option>
                                <option>S</option>
                                <option>M</option>
                                <option>L</option>
                                <option>XL</option>
                                <option>XXL</option>
                            </select>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="dietary" class="form-label">Dietary Preferences (Optional)</label>
                            <input type="text" class="form-control" id="dietary" name="dietary" placeholder="e.g., Vegetarian, Gluten-free">
                            <span class="invalid-feedback"></span>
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
            const form = document.querySelector('form');
            const fullNameInput = document.getElementById('fullName');
            const employeeIdInput = document.getElementById('employeeId');
            const sportsSelect = document.getElementById('sports');
            const tshirtSizeSelect = document.getElementById('tshirtSize');
            const contactEmailInput = document.getElementById('contactEmail');
            const contactPhoneInput = document.getElementById('contactPhone');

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

            fullNameInput.addEventListener('input', function() {
                const isValid = this.value.length >= 3;
                showFeedback(this, 'Full Name must be at least 3 characters.', isValid);
            });

            employeeIdInput.addEventListener('input', function() {
                const isValid = this.value.startsWith('JUD');
                showFeedback(this, 'Employee ID must start with "JUD".', isValid);
            });

            sportsSelect.addEventListener('change', function() {
                const selectedOptions = Array.from(this.options).filter(option => option.selected);
                const isValid = selectedOptions.length >= 1 && selectedOptions.length <= 3;
                showFeedback(this, 'You must select between 1 and 3 sports.', isValid);
            });

            tshirtSizeSelect.addEventListener('change', function() {
                const isValid = this.value !== '';
                showFeedback(this, 'Please select a T-shirt size.', isValid);
            });

            contactEmailInput.addEventListener('input', function() {
                const isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value);
                showFeedback(this, 'Please enter a valid email address.', isValid);
            });

            contactPhoneInput.addEventListener('input', function() {
                const isValid = /^\d{10,}$/.test(this.value);
                showFeedback(this, 'Please enter a valid phone number (at least 10 digits).', isValid);
            });
        });
        const sportsCheckboxes = document.querySelectorAll('input[name="sports[]"]');
        sportsCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const selectedCount = document.querySelectorAll('input[name="sports[]"]:checked').length;
                const feedbackElement = document.getElementById('sports-checkbox-group').nextElementSibling;

                if (selectedCount >= 1 && selectedCount <= 3) {
                    feedbackElement.innerText = '';
                    // You might need to add a class to a parent element to remove the 'is-invalid' state
                } else {
                    feedbackElement.innerText = 'You must select between 1 and 3 sports.';
                    // Add a class to a parent element to show the 'is-invalid' state
                }
            });
        });

    </script>
@endsection
