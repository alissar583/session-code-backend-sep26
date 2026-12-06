
@extends('layouts.app')

@section('title', 'Login | Center Booking')

@section('content')
<div class="login-card">

    <div class="login-brand">
        <span class="brand-icon">C</span>
        Center Booking
    </div>

    <h1>Welcome Back</h1>
    <p class="page-description">Sign in to access your management dashboard.</p>

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Email Address</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email"
                required
                autofocus
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary">
            Sign In
        </button>
    </form>

    <p class="form-hint" style="text-align:center; margin-top:25px;">
        Center Booking Management System
    </p>

</div>
@endsection
