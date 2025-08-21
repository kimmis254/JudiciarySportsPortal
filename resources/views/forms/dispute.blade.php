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
            <h1 class="h2">Dispute Registration Form</h1>
            <p class="text-secondary">Submit a dispute for review by the Disciplinary Committee.</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="#" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="submitterName" class="form-label">Submitter Name</label>
                            <input type="text" class="form-control" id="submitterName" name="submitter_name" required>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="employeeId" class="form-label">Employee ID</label>
                            <input type="text" class="form-control" id="employeeId" name="employee_id" required>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="teamName" class="form-label">Team Name (if applicable)</label>
                            <input type="text" class="form-control" id="teamName" name="team_name">
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="sport" class="form-label">Sport</label>
                            <input type="text" class="form-control" id="sport" name="sport" required>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="contactEmail" class="form-label">Contact Email</label>
                            <input type="email" class="form-control" id="contactEmail" name="contact_email" required>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="disputeType" class="form-label">Dispute Type</label>
                            <select class="form-select" id="disputeType" name="dispute_type" required>
                                <option value="" selected disabled>Select a dispute type</option>
                                <option>Scoring Error</option>
                                <option>Eligibility Issue</option>
                                <option>Rule Violation</option>
                                <option>Other</option>
                            </select>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description of Dispute</label>
                            <textarea class="form-control" id="description" name="description" rows="5" minlength="50" required></textarea>
                            <div class="form-text">Minimum 50 characters.</div>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="evidence" class="form-label">Supporting Evidence (Optional)</label>
                            <input type="file" class="form-control" id="evidence" name="evidence" accept=".pdf,.jpg,.jpeg,.png">
                            <div class="form-text">Accepted file types: PDF, JPG, JPEG, PNG. Max size: 5MB.</div>
                            <span class="invalid-feedback"></span>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3">Submit Dispute</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const submitterNameInput = document.getElementById('submitterName');
            const employeeIdInput = document.getElementById('employeeId');
            const contactEmailInput = document.getElementById('contactEmail');
            const disputeTypeSelect = document.getElementById('disputeType');
            const descriptionTextarea = document.getElementById('description');
            const evidenceInput = document.getElementById('evidence');

            function showFeedback(element, message, isValid) {
                const feedbackSpan = element.nextElementSibling;
                if (!feedbackSpan || !feedbackSpan.classList.contains('invalid-feedback')) {
                    return; // Ensure the element for feedback exists
                }
                if (isValid) {
                    element.classList.remove('is-invalid');
                    feedbackSpan.innerText = '';
                } else {
                    element.classList.add('is-invalid');
                    feedbackSpan.innerText = message;
                }
            }

            submitterNameInput.addEventListener('input', function() {
                const isValid = this.value.length >= 3;
                showFeedback(this, 'Submitter Name must be at least 3 characters.', isValid);
            });

            employeeIdInput.addEventListener('input', function() {
                const isValid = this.value.startsWith('JUD') && this.value.length > 3;
                showFeedback(this, 'Employee ID must start with "JUD" and be valid.', isValid);
            });

            contactEmailInput.addEventListener('input', function() {
                const isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value);
                showFeedback(this, 'Please enter a valid email address.', isValid);
            });

            disputeTypeSelect.addEventListener('change', function() {
                const isValid = this.value !== '';
                showFeedback(this, 'Please select a dispute type.', isValid);
            });

            descriptionTextarea.addEventListener('input', function() {
                const isValid = this.value.length >= 50;
                showFeedback(this, 'Description must be at least 50 characters.', isValid);
            });

            evidenceInput.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const fileSizeInMB = file.size / 1024 / 1024;
                    const acceptedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
                    const isValidSize = fileSizeInMB <= 5;
                    const isValidType = acceptedTypes.includes(file.type);

                    if (!isValidSize) {
                        showFeedback(this, 'File size must be 5MB or less.', false);
                    } else if (!isValidType) {
                        showFeedback(this, 'Invalid file type. Only PDF, JPG, JPEG, and PNG are accepted.', false);
                    } else {
                        showFeedback(this, '', true);
                    }
                } else {
                    showFeedback(this, '', true); // Clear feedback if no file is selected
                }
            });
        });
    </script>
@endsection
