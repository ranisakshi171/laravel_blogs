@extends('layouts.frontend')

@section('title', (isset($selectedCategory) ? $selectedCategory->name . ' - ' : '') . (isset($selectedTag) ? $selectedTag->name . ' - ' : '') . (isset($searchKeyword) ? 'Search: ' . $searchKeyword . ' - ' : '') . 'Blogs')

@section('meta_description', isset($selectedCategory) ? 'Browse all articles in ' . $selectedCategory->name : (isset($searchKeyword) ? 'Search results for ' . $searchKeyword : 'Browse all our blog posts and articles.'))

@section('content')
    <section class="hero-section" style="min-height: 50vh; padding: 120px 0 60px;">
        <div class="container">
            <div class="text-center">
                <h1 class="hero-title" style="font-size: 2.8rem;">
                    @if(isset($selectedCategory))
                        <span>{{ $selectedCategory->name }}</span>
                    @elseif(isset($selectedTag))
                        <span>#{{ $selectedTag->name }}</span>
                    @elseif(isset($searchKeyword))
                        Search: <span>"{{ $searchKeyword }}"</span>
                    @else
                        Our <span>Blog</span>
                    @endif
                </h1>
                <p class="hero-subtitle">
                    @if(isset($selectedCategory))
                        Explore all articles in {{ $selectedCategory->name }}
                    @elseif(isset($selectedTag))
                        Browse all articles tagged with #{{ $selectedTag->name }}
                    @elseif(isset($searchKeyword))
                        Showing results for "{{ $searchKeyword }}"
                    @else
                        Discover stories, insights, and ideas from our talented writers
                    @endif
                </p>
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    @if($blogs->count() > 0)
                        <div class="row g-4">
                            @foreach($blogs as $blog)
                                <div class="col-md-6">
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
                        <div class="mt-5">
                            {{ $blogs->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                            <h4>No blogs found</h4>
                            <p class="text-muted">Try adjusting your search or filter criteria.</p>
                            <a href="{{ route('blogs.index') }}" class="btn btn-pink">View All Blogs</a>
                        </div>
                    @endif
                </div>

                <div class="col-lg-4">
                    <div class="sidebar">
                        <div class="sidebar-widget">
                            <div class="search-form" id="ajax-search-form" style="position: relative;">
                                <div class="input-group">
                                    <input type="text" id="ajax-search-input" class="form-control" placeholder="Search blogs..." autocomplete="off">
                                    <button class="btn btn-pink" type="submit" onclick="event.preventDefault(); window.location.href='{{ route('blogs.search') }}?q=' + document.getElementById('ajax-search-input').value;">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                                <div id="search-results" class="ajax-search-results"></div>
                            </div>
                        </div>

                        <div class="sidebar-widget">
                            <h5 class="sidebar-widget-title">Categories</h5>
                            <ul class="sidebar-category-list">
                                @php
                                    $sidebarCategories = \App\Models\Category::withCount(['blogs' => function($q) { $q->published(); }])->get();
                                @endphp
                                @foreach($sidebarCategories as $cat)
                                    <li>
                                        <a href="{{ route('blogs.category', $cat) }}" class="{{ isset($selectedCategory) && $selectedCategory->id === $cat->id ? 'text-pink fw-bold' : '' }}">
                                            {{ $cat->name }}
                                            <span class="count">{{ $cat->blogs_count }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        @if(isset($featuredBlogs) && $featuredBlogs->count() > 0)
                        <div class="sidebar-widget">
                            <h5 class="sidebar-widget-title">Featured Posts</h5>
                            @foreach($featuredBlogs as $featured)
                                <div class="sidebar-post-item">
                                    <img src="{{ $featured->featuredImageUrl ?? 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=70&h=70&fit=crop' }}" alt="{{ $featured->title }}">
                                    <div class="post-info">
                                        <h6><a href="{{ route('blogs.show', $featured) }}">{{ $featured->title }}</a></h6>
                                        <small><i class="fas fa-calendar"></i> {{ $featured->published_at?->format('M d, Y') }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @endif

                        <div class="sidebar-widget">
                            <h5 class="sidebar-widget-title">Tags</h5>
                            <div class="tag-cloud">
                                @php
                                    $sidebarTags = \App\Models\Tag::withCount('blogs')->get();
                                @endphp
                                @foreach($sidebarTags as $tagItem)
                                    <a href="{{ route('blogs.tag', $tagItem) }}" class="{{ isset($selectedTag) && $selectedTag->id === $tagItem->id ? 'bg-pink text-white' : '' }}">{{ $tagItem->name }}</a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
