@extends('layouts.frontend')

@section('title', '404 - Page Not Found')

@section('content')
    <section class="section-padding" style="padding-top: 150px;">
        <div class="container text-center">
            <div style="font-size: 8rem; font-weight: 800; background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; line-height: 1;">
                404
            </div>
            <h2 class="fw-bold mb-3">Oops! Page Not Found</h2>
            <p class="text-muted mb-4" style="max-width: 500px; margin: 0 auto;">
                The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('home') }}" class="btn btn-pink btn-lg">
                    <i class="fas fa-home"></i> Go Home
                </a>
                <a href="{{ route('blogs.index') }}" class="btn btn-pink-outline btn-lg">
                    <i class="fas fa-newspaper"></i> Browse Blogs
                </a>
            </div>
        </div>
    </section>
@endsection
