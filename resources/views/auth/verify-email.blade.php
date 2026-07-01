@extends('layouts.guest')

@section('title', 'Verify Email')

@section('content')
    <div class="auth-card">
        <div class="auth-header">
            <a href="{{ route('home') }}" class="brand"><i class="fas fa-heart"></i> {{ config('app.name') }}</a>
            <h4>Verify Email</h4>
            <p>Thanks for signing up! Please verify your email address.</p>
        </div>

        @if(session('status') == 'verification-link-sent')
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> A new verification link has been sent to your email.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="mb-4 text-muted">
            Before proceeding, please check your email for a verification link. If you did not receive the email, click below to request another.
        </div>

        <div class="d-flex justify-content-between mt-4">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-pink">
                    <i class="fas fa-paper-plane me-2"></i> Resend Verification
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-pink-outline">
                    <i class="fas fa-sign-out-alt me-2"></i> Log Out
                </button>
            </form>
        </div>
    </div>
@endsection
