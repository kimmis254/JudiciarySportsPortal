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
            <h1 class="h2">Event Feedback Form</h1>
            <p class="text-secondary">We value your feedback. Please share your thoughts on the Judiciary Sports Day event.</p>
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
                                <option value="Volunteer">Volunteer</option>
                                <option value="Spectator">Spectator</option>
                                <option value="Sponsor">Sponsor</option>
                                <option value="Other">Other</option>
                            </select>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3" id="employeeIdField" style="display: none;">
                            <label for="employeeId" class="form-label">Employee ID</label>
                            <input type="text" class="form-control" id="employeeId" name="employee_id">
                            <div class="form-text">Required for Judiciary Staff roles. Must start with "JUD".</div>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="eventRating" class="form-label">Event Rating</label>
                            <div class="d-flex" id="eventRating">
                                @for ($i = 1; $i <= 5; $i++)
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="radio" name="event_rating" id="rating{{ $i }}" value="{{ $i }}" required>
                                        <label class="form-check-label" for="rating{{ $i }}">{{ $i }} Star</label>
                                    </div>
                                @endfor
                            </div>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="feedbackCategory" class="form-label">Feedback Category</label>
                            <select class="form-select" id="feedbackCategory" name="feedback_category" required>
                                <option value="" selected disabled>Select a category</option>
                                <option>Organization</option>
                                <option>Facilities</option>
                                <option>Events</option>
                                <option>Communication</option>
                                <option>Other</option>
                            </select>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="feedbackDetails" class="form-label">Feedback Details</label>
                            <textarea class="form-control" id="feedbackDetails" name="feedback_details" rows="5" minlength="20" required></textarea>
                            <div class="form-text">Minimum 20 characters.</div>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="suggestions" class="form-label">Suggestions for Improvement (Optional)</label>
                            <textarea class="form-control" id="suggestions" name="suggestions" rows="3"></textarea>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="contactEmail" class="form-label">Email Address (Optional for follow-up)</label>
                            <input type="email" class="form-control" id="contactEmail" name="contact_email">
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3 form-check">
                            <input class="form-check-input" type="checkbox" id="permissionToContact" name="permission_to_contact" value="1" required>
                            <label class="form-check-label" for="permissionToContact">
                                I give permission to be contacted for follow-up.
                            </label>
                            <span class="invalid-feedback"></span>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3">Submit Feedback</button>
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
            const eventRatingRadios = document.querySelectorAll('input[name="event_rating"]');
            const feedbackCategorySelect = document.getElementById('feedbackCategory');
            const feedbackDetailsTextarea = document.getElementById('feedbackDetails');
            const contactEmailInput = document.getElementById('contactEmail');
            const permissionCheckbox = document.getElementById('permissionToContact');

            function showFeedback(element, message, isValid) {
                let feedbackSpan = element.parentNode.querySelector('.invalid-feedback');
                if (!feedbackSpan) {
                    const parent = element.closest('.mb-3');
                    if(parent) {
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

            roleSelect.addEventListener('change', function() {
                const role = this.value;
                if (role === 'Participant' || role === 'Non-Participant Staff') {
                    employeeIdField.style.display = 'block';
                    employeeIdInput.setAttribute('required', 'required');
                } else {
                    employeeIdField.style.display = 'none';
                    employeeIdInput.removeAttribute('required');
                    employeeIdInput.value = '';
                    showFeedback(employeeIdInput, '', true);
                }
            });

            fullNameInput.addEventListener('input', function() {
                const isValid = this.value.length > 0;
                showFeedback(this, 'Full Name is required.', isValid);
            });

            employeeIdInput.addEventListener('input', function() {
                const isValid = this.value.startsWith('JUD');
                showFeedback(this, 'Employee ID must start with "JUD".', isValid);
            });

            eventRatingRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    let isChecked = document.querySelector('input[name="event_rating"]:checked');
                    showFeedback(document.getElementById('eventRating'), 'Please select a rating.', isChecked);
                });
            });

            feedbackCategorySelect.addEventListener('change', function() {
                const isValid = this.value !== '';
                showFeedback(this, 'Please select a category.', isValid);
            });

            feedbackDetailsTextarea.addEventListener('input', function() {
                const isValid = this.value.length >= 20;
                showFeedback(this, 'Feedback must be at least 20 characters.', isValid);
            });

            contactEmailInput.addEventListener('input', function() {
                if (this.value.length > 0) {
                    const isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value);
                    showFeedback(this, 'Please enter a valid email address.', isValid);
                } else {
                    showFeedback(this, '', true);
                }
            });

            permissionCheckbox.addEventListener('change', function() {
                showFeedback(this, 'You must give permission to be contacted.', this.checked);
            });
        });
    </script>
@endsection
