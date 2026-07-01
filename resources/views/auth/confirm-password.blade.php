@extends('layouts.guest')

@section('title', 'Confirm Password')

@section('content')
    <div class="auth-card">
        <div class="auth-header">
            <a href="{{ route('home') }}" class="brand"><i class="fas fa-heart"></i> {{ config('app.name') }}</a>
            <h4>Confirm Password</h4>
            <p>This is a secure area. Please confirm your password before continuing.</p>
        </div>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <div class="form-floating mb-3">
                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" required autocomplete="current-password">
                <label for="password"><i class="fas fa-lock me-1"></i> Password</label>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-pink w-100">
                <i class="fas fa-check me-2"></i> Confirm
            </button>
        </form>
    </div>
@endsection
