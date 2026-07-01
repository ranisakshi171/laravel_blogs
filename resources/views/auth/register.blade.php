@extends('layouts.guest')

@section('title', 'Register')

@section('content')
    <div class="auth-card">
        <div class="auth-header">
            <a href="{{ route('home') }}" class="brand"><i class="fas fa-heart"></i> {{ config('app.name') }}</a>
            <h4>Create Account</h4>
            <p>Join our community</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-floating mb-3">
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="Your Name" value="{{ old('name') }}" required autofocus autocomplete="name">
                <label for="name"><i class="fas fa-user me-1"></i> Name</label>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-floating mb-3">
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="name@example.com" value="{{ old('email') }}" required autocomplete="username">
                <label for="email"><i class="fas fa-envelope me-1"></i> Email</label>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-floating mb-3">
                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" required autocomplete="new-password">
                <label for="password"><i class="fas fa-lock me-1"></i> Password</label>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-floating mb-3">
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Confirm Password" required autocomplete="new-password">
                <label for="password_confirmation"><i class="fas fa-lock me-1"></i> Confirm Password</label>
                @error('password_confirmation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-pink w-100 mb-3">
                <i class="fas fa-user-plus me-2"></i> Register
            </button>

            <p class="text-center mb-0 text-muted">
                Already have an account?
                <a href="{{ route('login') }}" style="color: var(--pink-primary);">Sign in</a>
            </p>
        </form>
    </div>
@endsection
