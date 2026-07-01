@extends('layouts.frontend')

@section('title', '403 - Access Denied')

@section('content')
    <section class="section-padding" style="padding-top: 150px;">
        <div class="container text-center">
            <div style="font-size: 8rem; font-weight: 800; background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; line-height: 1;">
                403
            </div>
            <h2 class="fw-bold mb-3">Access Denied</h2>
            <p class="text-muted mb-4" style="max-width: 500px; margin: 0 auto;">
                You do not have permission to access this page. Please contact the administrator if you believe this is a mistake.
            </p>
            <a href="{{ route('home') }}" class="btn btn-pink btn-lg">
                <i class="fas fa-home"></i> Go Home
            </a>
        </div>
    </section>
@endsection
