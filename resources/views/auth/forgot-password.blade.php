@extends('layouts.guest')

@section('title', 'Forgot Password')

@section('content')
    <div class="auth-card">
        <div class="auth-header">
            <a href="{{ route('home') }}" class="brand"><i class="fas fa-heart"></i> {{ config('app.name') }}</a>
            <h4>Forgot Password?</h4>
            <p>No worries, we'll send you reset instructions.</p>
        </div>

        @if(session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="form-floating mb-3">
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="name@example.com" value="{{ old('email') }}" required autofocus>
                <label for="email"><i class="fas fa-envelope me-1"></i> Email</label>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-pink w-100 mb-3">
                <i class="fas fa-paper-plane me-2"></i> Send Reset Link
            </button>

            <p class="text-center mb-0">
                <a href="{{ route('login') }}" style="color: var(--pink-primary);">
                    <i class="fas fa-arrow-left me-1"></i> Back to login
                </a>
            </p>
        </form>
    </div>
@endsection
