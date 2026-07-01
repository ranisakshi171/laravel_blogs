@extends('layouts.frontend')

@section('title', 'About Us - ' . config('app.name'))

@section('meta_description', 'Learn more about our blog and our mission to bring you the best content.')

@section('content')
    <section class="about-hero">
        <div class="container text-center">
            <h1 class="fw-bold" style="font-size: 2.8rem;">About <span style="color: var(--pink-primary);">Us</span></h1>
            <p class="text-white-50 mt-3" style="font-size: 1.1rem; max-width: 600px; margin: 0 auto;">
                We are passionate about sharing knowledge, ideas, and stories that inspire and inform.
            </p>
        </div>
    </section>

    <section class="about-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&h=400&fit=crop" alt="Our Team" class="img-fluid rounded-4 shadow">
                </div>
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-4">Our <span style="color: var(--pink-primary);">Story</span></h2>
                    <p class="text-muted mb-4">
                        Founded in 2024, {{ config('app.name') }} started as a small passion project between friends who wanted to create a space for meaningful content. What began as a simple blog has grown into a vibrant community of writers, readers, and thinkers.
                    </p>
                    <p class="text-muted mb-4">
                        Our mission is simple: to provide high-quality, insightful, and engaging content that educates, entertains, and inspires. We cover a wide range of topics including technology, lifestyle, business, health, and creative arts.
                    </p>
                    <p class="text-muted mb-4">
                        We believe in the power of words to change perspectives and bring people together. Every article we publish is carefully crafted with our readers in mind.
                    </p>
                    <a href="{{ route('blogs.index') }}" class="btn btn-pink">
                        <i class="fas fa-newspaper"></i> Explore Our Blogs
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Our <span style="color: var(--pink-primary);">Values</span></h2>
                <p class="section-subtitle">What drives us every day</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="contact-info-card" style="text-align: left;">
                        <div class="icon" style="background: var(--pink-light); color: var(--pink-primary);">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h5>Innovation</h5>
                        <p class="text-muted">We constantly push boundaries and explore new ideas to bring fresh perspectives to our readers.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-info-card" style="text-align: left;">
                        <div class="icon" style="background: var(--pink-light); color: var(--pink-primary);">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h5>Community</h5>
                        <p class="text-muted">We foster a welcoming community where every voice matters and every story finds its audience.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-info-card" style="text-align: left;">
                        <div class="icon" style="background: var(--pink-light); color: var(--pink-primary);">
                            <i class="fas fa-star"></i>
                        </div>
                        <h5>Quality</h5>
                        <p class="text-muted">We are committed to delivering well-researched, thoughtfully written content that adds real value.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="container text-center">
            <h2 class="fw-bold mb-3">Join Our <span style="color: var(--pink-primary);">Journey</span></h2>
            <p class="text-muted mb-4" style="max-width: 500px; margin: 0 auto 30px;">
                Whether you're a reader or a writer, there's a place for you here. Start exploring today.
            </p>
            <a href="{{ route('register') }}" class="btn btn-pink btn-lg">
                <i class="fas fa-user-plus"></i> Join Us Today
            </a>
        </div>
    </section>
@endsection
