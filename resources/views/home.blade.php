@extends('layouts.frontend')

@section('title', config('app.name') . ' - A Beautiful Blog')

@section('meta_description', 'Discover amazing stories, insights, and ideas. A beautiful blog about life, technology, and everything in between.')

@section('content')
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <span class="badge bg-pink mb-3 px-3 py-2 rounded-pill fade-in" style="background: var(--gradient-primary);">
                            <i class="fas fa-fire me-1"></i> Welcome to {{ config('app.name') }}
                        </span>
                        <h1 class="hero-title fade-in fade-in-delay-1">
                            Discover Amazing <span>Stories</span> & Ideas
                        </h1>
                        <p class="hero-subtitle fade-in fade-in-delay-2">
                            Dive into a world of captivating articles, expert insights, and inspiring stories curated just for you. Join our community of curious minds.
                        </p>
                        <div class="d-flex flex-wrap gap-3 fade-in fade-in-delay-3">
                            <a href="{{ route('blogs.index') }}" class="btn btn-pink btn-lg">
                                <i class="fas fa-newspaper"></i> Explore Blogs
                            </a>
                            <a href="{{ route('about') }}" class="btn btn-pink-outline btn-lg">
                                <i class="fas fa-info-circle"></i> Learn More
                            </a>
                        </div>
                        <div class="d-flex gap-4 mt-4 fade-in fade-in-delay-4">
                            <div>
                                <h3 class="text-white fw-bold mb-0">50+</h3>
                                <small class="text-muted">Blog Posts</small>
                            </div>
                            <div>
                                <h3 class="text-white fw-bold mb-0">{{ \App\Models\Category::count() }}+</h3>
                                <small class="text-muted">Categories</small>
                            </div>
                            <div>
                                <h3 class="text-white fw-bold mb-0">{{ \App\Models\User::count() }}+</h3>
                                <small class="text-muted">Happy Readers</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="hero-image text-center">
                        <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=600&h=400&fit=crop" alt="Blog" class="img-fluid rounded-4 shadow-lg">
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($featuredBlogs->count() > 0)
    <section class="section-padding bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Featured <span style="color: var(--pink-primary);">Blogs</span></h2>
                <p class="section-subtitle">Hand-picked articles you shouldn't miss</p>
            </div>
            <div class="row g-4">
                @foreach($featuredBlogs as $blog)
                    <div class="col-lg-4 col-md-6">
                        <div class="blog-card h-100">
                            <div class="blog-card-image">
                                <img src="{{ $blog->featuredImageUrl ?? 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=400&h=250&fit=crop' }}" alt="{{ $blog->title }}">
                                @if($blog->category)
                                    <span class="category-badge">{{ $blog->category->name }}</span>
                                @endif
                            </div>
                            <div class="blog-card-body">
                                <div class="blog-card-meta">
                                    <span><i class="fas fa-user"></i> {{ $blog->user->name }}</span>
                                    <span><i class="fas fa-calendar"></i> {{ $blog->published_at?->format('M d, Y') }}</span>
                                    <span><i class="fas fa-clock"></i> {{ $blog->reading_time }}</span>
                                </div>
                                <h5 class="blog-card-title">
                                    <a href="{{ route('blogs.show', $blog) }}">{{ $blog->title }}</a>
                                </h5>
                                <p class="blog-card-text">{{ $blog->short_description ?? Str::limit(strip_tags($blog->content), 120) }}</p>
                            </div>
                            <div class="blog-card-footer">
                                <div class="blog-card-author">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($blog->user->name) }}&background=ff4fa3&color=fff" alt="{{ $blog->user->name }}">
                                    <span>{{ $blog->user->name }}</span>
                                </div>
                                <a href="{{ route('blogs.show', $blog) }}" class="btn btn-pink btn-pink-sm">
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <section class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Latest <span style="color: var(--pink-primary);">Posts</span></h2>
                <p class="section-subtitle">Stay updated with our newest content</p>
            </div>
            <div class="row g-4">
                @foreach($latestBlogs as $blog)
                    <div class="col-lg-4 col-md-6">
                        <div class="blog-card h-100">
                            <div class="blog-card-image">
                                <img src="{{ $blog->featuredImageUrl ?? 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=400&h=250&fit=crop' }}" alt="{{ $blog->title }}">
                                @if($blog->category)
                                    <span class="category-badge">{{ $blog->category->name }}</span>
                                @endif
                            </div>
                            <div class="blog-card-body">
                                <div class="blog-card-meta">
                                    <span><i class="fas fa-user"></i> {{ $blog->user->name }}</span>
                                    <span><i class="fas fa-calendar"></i> {{ $blog->published_at?->format('M d, Y') }}</span>
                                    <span><i class="fas fa-clock"></i> {{ $blog->reading_time }}</span>
                                </div>
                                <h5 class="blog-card-title">
                                    <a href="{{ route('blogs.show', $blog) }}">{{ $blog->title }}</a>
                                </h5>
                                <p class="blog-card-text">{{ $blog->short_description ?? Str::limit(strip_tags($blog->content), 120) }}</p>
                            </div>
                            <div class="blog-card-footer">
                                <div class="blog-card-author">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($blog->user->name) }}&background=ff4fa3&color=fff" alt="{{ $blog->user->name }}">
                                    <span>{{ $blog->user->name }}</span>
                                </div>
                                <a href="{{ route('blogs.show', $blog) }}" class="btn btn-pink btn-pink-sm">
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-5">
                <a href="{{ route('blogs.index') }}" class="btn btn-pink btn-lg">
                    <i class="fas fa-newspaper"></i> View All Blogs
                </a>
            </div>
        </div>
    </section>

    <section class="section-padding bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Explore <span style="color: var(--pink-primary);">Categories</span></h2>
                <p class="section-subtitle">Find content that interests you</p>
            </div>
            <div class="row g-4">
                @foreach($categories as $category)
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('blogs.category', $category) }}" class="text-decoration-none">
                            <div class="category-card">
                                <div class="icon">
                                    <i class="fas fa-folder-open"></i>
                                </div>
                                <h5>{{ $category->name }}</h5>
                                <p>{{ $category->blogs_count }} Articles</p>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-padding" style="background: linear-gradient(135deg, #1d1d1d, #2d1d25);">
        <div class="container text-center">
            <h2 class="text-white fw-bold mb-3" style="font-size: 2.2rem;">Ready to Start Reading?</h2>
            <p class="text-white-50 mb-4" style="font-size: 1.1rem; max-width: 600px; margin: 0 auto 30px;">
                Join our community of readers and never miss an update. Subscribe to our newsletter.
            </p>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <form class="d-flex gap-2">
                        <input type="email" class="form-control form-control-lg" placeholder="Enter your email" style="border-radius: 50px;">
                        <button type="submit" class="btn btn-pink btn-lg px-4 flex-shrink-0">
                            <i class="fas fa-paper-plane me-2"></i> Subscribe
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
