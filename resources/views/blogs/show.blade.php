@extends('layouts.frontend')

@section('title', $blog->title . ' - ' . config('app.name'))

@section('meta_description', $blog->meta_description ?? $blog->short_description ?? Str::limit(strip_tags($blog->content), 160))

@section('content')
    <section class="single-blog-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    @if($blog->category)
                        <a href="{{ route('blogs.category', $blog->category) }}" class="category-badge text-decoration-none">
                            {{ $blog->category->name }}
                        </a>
                    @endif
                    <h1>{{ $blog->title }}</h1>
                    <div class="single-blog-meta justify-content-center">
                        <span><i class="fas fa-user"></i> {{ $blog->user->name }}</span>
                        <span><i class="fas fa-calendar"></i> {{ $blog->published_at?->format('F d, Y') }}</span>
                        <span><i class="fas fa-clock"></i> {{ $blog->reading_time }}</span>
                        <span><i class="fas fa-eye"></i> {{ $blog->views }} views</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="breadcrumb-area">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('blogs.index') }}">Blogs</a></li>
                    @if($blog->category)
                        <li class="breadcrumb-item"><a href="{{ route('blogs.category', $blog->category) }}">{{ $blog->category->name }}</a></li>
                    @endif
                    <li class="breadcrumb-item active">{{ Str::limit($blog->title, 30) }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="blog-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    @if($blog->featuredImageUrl)
                        <img src="{{ $blog->featuredImageUrl }}" alt="{{ $blog->title }}" class="img-fluid rounded-4 mb-4 w-100">
                    @endif

                    <div class="blog-content-text">
                        {!! $blog->content !!}
                    </div>

                    @if($blog->tags->count() > 0)
                        <div class="mt-4 pt-4 border-top">
                            <strong class="me-2">Tags:</strong>
                            @foreach($blog->tags as $tag)
                                <a href="{{ route('blogs.tag', $tag) }}" class="badge bg-pink text-decoration-none me-1 px-3 py-2 rounded-pill" style="background: var(--gradient-primary);">
                                    #{{ $tag->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <div class="d-flex align-items-center gap-4 mt-4 pt-4 border-top">
                        @auth
                            <form method="POST" action="{{ route('blogs.like', $blog) }}" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-sm d-flex align-items-center gap-1 px-3 py-2 rounded-pill @if($blog->isLikedByAuthUser()) btn-pink @else btn-pink-outline @endif" style="border-width: 1.5px;">
                                    <i class="fas fa-heart"></i>
                                    <span>{{ $blog->likes()->count() }}</span>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-pink-outline btn-pink-sm d-flex align-items-center gap-1">
                                <i class="far fa-heart"></i>
                                <span>{{ $blog->likes()->count() }}</span>
                            </a>
                        @endauth
                        <span class="d-flex align-items-center gap-1 text-muted">
                            <i class="fas fa-comment"></i>
                            {{ $blog->comments()->count() }} Comments
                        </span>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mt-4 pt-4 border-top">
                        <div class="d-flex align-items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($blog->user->name) }}&background=ff4fa3&color=fff&size=60" alt="{{ $blog->user->name }}" class="rounded-circle" width="60">
                            <div>
                                <h6 class="mb-1 fw-bold">{{ $blog->user->name }}</h6>
                                <small class="text-muted">Author</small>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="#" class="btn btn-pink-outline btn-pink-sm" onclick="window.print()">
                                <i class="fas fa-print"></i>
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="btn btn-pink-outline btn-pink-sm">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($blog->title) }}" target="_blank" class="btn btn-pink-outline btn-pink-sm">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-top" id="comments">
                        <h3 class="fw-bold mb-4">Comments ({{ $blog->comments()->count() }})</h3>

                        @auth
                            <form action="{{ route('blogs.comment.store', $blog) }}" method="POST" class="mb-4">
                                @csrf
                                <div class="mb-3">
                                    <textarea name="body" class="form-control" rows="3" placeholder="Write a comment..." maxlength="1000" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-pink btn-pink-sm">
                                    <i class="fas fa-paper-plane"></i> Post Comment
                                </button>
                            </form>
                        @else
                            <div class="alert alert-info mb-4">
                                <a href="{{ route('login') }}">Login</a> to post a comment.
                            </div>
                        @endauth

                        @forelse($blog->comments()->with('user')->latest()->get() as $comment)
                            <div class="d-flex gap-3 mb-4">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($comment->user->name) }}&background=ff4fa3&color=fff&size=40" class="rounded-circle" width="40" height="40">
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong>{{ $comment->user->name }}</strong>
                                        <div>
                                            <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                            @auth
                                                @if($comment->user_id === auth()->id() || auth()->user()->isAdmin())
                                                    <form action="{{ route('blogs.comment.destroy', [$blog, $comment]) }}" method="POST" class="d-inline ms-2" onsubmit="return confirm('Delete this comment?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm text-danger p-0 border-0 bg-transparent"><i class="fas fa-trash"></i></button>
                                                    </form>
                                                @endif
                                            @endauth
                                        </div>
                                    </div>
                                    <p class="mb-0 mt-1">{{ $comment->body }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">No comments yet. Be the first to comment!</p>
                        @endforelse
                    </div>

                    @if($relatedBlogs->count() > 0)
                        <div class="mt-5 pt-4 border-top">
                            <h3 class="fw-bold mb-4">Related Posts</h3>
                            <div class="row g-4">
                                @foreach($relatedBlogs as $related)
                                    <div class="col-md-4">
                                        <div class="blog-card h-100">
                                            <div class="blog-card-image" style="height: 150px;">
                                                <img src="{{ $related->featuredImageUrl ?? 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=400&h=250&fit=crop' }}" alt="{{ $related->title }}">
                                            </div>
                                            <div class="blog-card-body p-3">
                                                <div class="blog-card-meta mb-1" style="font-size: 0.8rem;">
                                                    <span><i class="fas fa-calendar"></i> {{ $related->published_at?->format('M d, Y') }}</span>
                                                </div>
                                                <h6 class="blog-card-title" style="font-size: 0.95rem;">
                                                    <a href="{{ route('blogs.show', $related) }}">{{ $related->title }}</a>
                                                </h6>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
