@extends('layouts.auth')

@section('content')
    <div class="auth-box animate__animated animate__fadeIn">
        <div class="header">
            <h6 class="portal-text">Create an Account</h6>
        </div>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            @if ($errors->any())
                <div class="alert alert-danger text-center animate__animated animate__shakeX">
                    Please correct the errors below and try again.
                </div>
            @endif

            <div class="form-group animate__animated animate__fadeInUp">
                <label for="name">Full Name</label>
                <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                @error('name')
                <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group animate__animated animate__fadeInUp animate__delay-1s">
                <label for="email">Email Address</label>
                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autocomplete="email">
                @error('email')
                <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group animate__animated animate__fadeInUp animate__delay-2s">
                <label for="password">Password</label>
                <input id="password" type="password" class="form-control" name="password" required autocomplete="new-password">
                @error('password')
                <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group animate__animated animate__fadeInUp animate__delay-3s">
                <label for="password-confirm">Confirm Password</label>
                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
            </div>

            <div class="form-group mt-4 animate__animated animate__fadeInUp animate__delay-4s">
                <button type="submit" class="btn btn-primary btn-block">
                    Register
                </button>
            </div>

            <hr class="my-4">

            <div class="text-center animate__animated animate__fadeInUp animate__delay-5s">
                Already have an account? <a href="{{ route('login') }}" class="forgot-password">Login here</a>
            </div>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const passwordConfirmInput = document.getElementById('password-confirm');

            function createErrorMessage(input, message) {
                let errorSpan = input.parentNode.querySelector('.invalid-feedback');
                if (!errorSpan) {
                    errorSpan = document.createElement('span');
                    errorSpan.className = 'invalid-feedback d-block';
                    input.parentNode.appendChild(errorSpan);
                }
                errorSpan.innerText = message;
            }

            function clearErrorMessage(input) {
                input.classList.remove('is-invalid');
                const errorSpan = input.parentNode.querySelector('.invalid-feedback');
                if (errorSpan) {
                    errorSpan.innerText = '';
                }
            }

            nameInput.addEventListener('input', function() {
                const pattern = /^[a-zA-Z\s]+$/;
                if (!pattern.test(this.value)) {
                    this.classList.add('is-invalid');
                    createErrorMessage(this, 'Full Name can only contain letters and spaces.');
                } else {
                    clearErrorMessage(this);
                }
            });

            emailInput.addEventListener('input', function() {
                const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!pattern.test(this.value)) {
                    this.classList.add('is-invalid');
                    createErrorMessage(this, 'Please enter a valid email address.');
                } else {
                    clearErrorMessage(this);
                }
            });

            passwordInput.addEventListener('input', function() {
                if (this.value.length < 8) {
                    this.classList.add('is-invalid');
                    createErrorMessage(this, 'Password must be at least 8 characters.');
                } else {
                    clearErrorMessage(this);
                }
            });

            passwordConfirmInput.addEventListener('input', function() {
                if (this.value !== passwordInput.value) {
                    this.classList.add('is-invalid');
                    createErrorMessage(this, 'Passwords do not match.');
                } else {
                    clearErrorMessage(this);
                }
            });
        });
    </script>
@endsection
