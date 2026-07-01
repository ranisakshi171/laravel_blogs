@extends('layouts.guest')

@section('title', 'Reset Password')

@section('content')
    <div class="auth-card">
        <div class="auth-header">
            <a href="{{ route('home') }}" class="brand"><i class="fas fa-heart"></i> {{ config('app.name') }}</a>
            <h4>Reset Password</h4>
            <p>Enter your new password below.</p>
        </div>

        <form method="POST" action="{{ route('password.store') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="form-floating mb-3">
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="name@example.com" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">
                <label for="email"><i class="fas fa-envelope me-1"></i> Email</label>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-floating mb-3">
                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="New Password" required autocomplete="new-password">
                <label for="password"><i class="fas fa-lock me-1"></i> New Password</label>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-floating mb-3">
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Confirm New Password" required autocomplete="new-password">
                <label for="password_confirmation"><i class="fas fa-lock me-1"></i> Confirm Password</label>
                @error('password_confirmation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-pink w-100 mb-3">
                <i class="fas fa-save me-2"></i> Reset Password
            </button>
        </form>
    </div>
@endsection
