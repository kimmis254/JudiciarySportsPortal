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
            <h1 class="h2">Team Registration</h1>
            <p class="text-secondary">Register a team for a sport and add all team members.</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="#" method="POST" id="teamRegistrationForm">
                        @csrf
                        <h5 class="fw-bold mb-3">Team Details</h5>
                        <div class="mb-3">
                            <label for="teamName" class="form-label">Team Name</label>
                            <input type="text" class="form-control" id="teamName" name="team_name" required>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="sport" class="form-label">Sport</label>
                            <select class="form-select" id="sport" name="sport" required>
                                <option value="" selected disabled>Select a sport</option>
                                <option>Football</option>
                                <option>Volleyball</option>
                                <option>Basketball</option>
                                <option>Netball</option>
                            </select>
                            <span class="invalid-feedback"></span>
                        </div>

                        <h5 class="fw-bold mt-4 mb-3">Team Captain Details</h5>
                        <div class="mb-3">
                            <label for="captainName" class="form-label">Captain's Full Name</label>
                            <input type="text" class="form-control" id="captainName" name="captain_name" required>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="captainEmployeeId" class="form-label">Captain's Employee ID</label>
                            <input type="text" class="form-control" id="captainEmployeeId" name="captain_employee_id" required>
                            <div class="form-text">Must start with "JUD".</div>
                            <span class="invalid-feedback"></span>
                        </div>

                        <h5 class="fw-bold mt-4 mb-3">Team Members</h5>
                        <div id="teamMembers">
                            <div class="row mb-3 member-row">
                                <div class="col-md-6">
                                    <label class="form-label">Member Name</label>
                                    <input type="text" class="form-control member-name-input" name="members[0][name]" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Member Employee ID</label>
                                    <input type="text" class="form-control member-employee-id-input" name="members[0][employee_id]" required>
                                    <div class="form-text">Must start with "JUD".</div>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="addTeamMember()">+ Add Member</button>

                        <div class="mb-3 mt-4">
                            <label for="notes" class="form-label">Additional Notes (Optional)</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">Register Team</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let memberCount = 1;
            const container = document.getElementById('teamMembers');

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

            // Function to add new team member fields
            window.addTeamMember = function() {
                const newMemberDiv = document.createElement('div');
                newMemberDiv.className = 'row mb-3 member-row';
                newMemberDiv.innerHTML = `
                    <div class="col-md-6">
                        <label class="form-label">Member Name</label>
                        <input type="text" class="form-control member-name-input" name="members[${memberCount}][name]" required>
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Member Employee ID</label>
                        <input type="text" class="form-control member-employee-id-input" name="members[${memberCount}][employee_id]" required>
                        <div class="form-text">Must start with "JUD".</div>
                        <span class="invalid-feedback"></span>
                    </div>
                `;
                container.appendChild(newMemberDiv);
                memberCount++;
            };

            // Real-time validation for initial fields
            document.getElementById('teamName').addEventListener('input', function() {
                showFeedback(this, 'Team Name is required.', this.value.length > 0);
            });
            document.getElementById('sport').addEventListener('change', function() {
                showFeedback(this, 'Please select a sport.', this.value.length > 0);
            });
            document.getElementById('captainName').addEventListener('input', function() {
                showFeedback(this, "Captain's Full Name is required.", this.value.length > 0);
            });
            document.getElementById('captainEmployeeId').addEventListener('input', function() {
                showFeedback(this, 'Employee ID must start with "JUD".', this.value.startsWith('JUD'));
            });

            // Event delegation for dynamically added members
            container.addEventListener('input', function(e) {
                if (e.target.classList.contains('member-name-input')) {
                    showFeedback(e.target, 'Member Name is required.', e.target.value.length > 0);
                }
                if (e.target.classList.contains('member-employee-id-input')) {
                    showFeedback(e.target, 'Employee ID must start with "JUD".', e.target.value.startsWith('JUD'));
                }
            });
        });
    </script>
@endsection
