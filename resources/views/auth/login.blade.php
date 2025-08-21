@extends('layouts.auth')

@section('content')
    <div class="login-card-container">
        <form method="POST" action="{{ route('login') }}">
            @csrf

            @if ($errors->has('email') || $errors->has('password'))
                <div class="alert alert-danger text-center animate__animated animate__shakeX" role="alert">
                    Invalid credentials. Please try again.
                </div>
            @endif

            <div class="form-group animate__animated animate__fadeInUp">
                <label for="email">Username/Email ID</label>
                <div class="input-group">
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus>
                </div>
                @error('email')
                <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group animate__animated animate__fadeInUp animate__delay-1s">
                <label for="password">Password</label>
                <div class="input-group">
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required>
                </div>
                @error('password')
                <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group mt-4 animate__animated animate__fadeInUp animate__delay-2s">
                <button type="submit" class="btn btn-primary btn-block animate__animated animate__pulse animate__infinite">
                    Sign In
                </button>
            </div>

            <div class="text-center mt-3 animate__animated animate__fadeInUp animate__delay-3s">
                <a href="{{ route('password.request') }}" class="forgot-password">Forgot password?</a>
            </div>
            <hr class="my-4">
            <div class="text-center animate__animated animate__fadeInUp animate__delay-4s">
                <a href="{{ route('register') }}" class="btn btn-secondary btn-block">
                    Create an account
                </a>
            </div>
        </form>
    </div>
@endsection
