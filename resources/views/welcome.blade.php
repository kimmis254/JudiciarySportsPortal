@extends('layouts.welcome')

@section('content')
    <img src="{{ asset('images/judiciary-logo.png') }}" alt="Judiciary of Kenya Logo" class="logo">
    <h1 class="display-4 fw-bold mb-3">Judiciary of Kenya</h1>
    <h2 class="h4 mb-4">Sports Portal</h2>
    <p class="lead mb-4">"Justice Be Our Shield and Defender" 🛡️</p>
    <div class="d-flex justify-content-center gap-3">
        <a href="{{ route('login') }}" class="btn btn-golden btn-lg">Login</a>
        <a href="{{ route('register') }}" class="btn btn-light btn-lg">Register</a>
    </div>
@endsection
