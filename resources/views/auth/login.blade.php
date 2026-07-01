@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <div class="auth-card">
        <div class="auth-header">
            <a href="{{ route('home') }}" class="brand"><i class="fas fa-heart"></i> {{ config('app.name') }}</a>
            <h4>Welcome Back!</h4>
            <p>Sign in to your account</p>
        </div>

        @if(session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-floating mb-3">
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="name@example.com" value="{{ old('email') }}" required autofocus autocomplete="username">
                <label for="email"><i class="fas fa-envelope me-1"></i> Email</label>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-floating mb-3">
                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" required autocomplete="current-password">
                <label for="password"><i class="fas fa-lock me-1"></i> Password</label>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input type="checkbox" name="remember" id="remember" class="form-check-input">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>
                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-decoration-none" style="color: var(--pink-primary); font-size: 0.9rem;">
                        Forgot Password?
                    </a>
                @endif
            </div>

            <button type="submit" class="btn btn-pink w-100 mb-3">
                <i class="fas fa-sign-in-alt me-2"></i> Sign In
            </button>

            <p class="text-center mb-0 text-muted">
                Don't have an account?
                <a href="{{ route('register') }}" style="color: var(--pink-primary);">Create one</a>
            </p>
        </form>
    </div>
@endsection
