@extends('layouts.admin')

@section('title', $blog->title)
@section('page_title', 'Blog Details')

@section('content')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5><i class="fas fa-newspaper me-2" style="color: var(--pink-primary);"></i> {{ $blog->title }}</h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-pink btn-pink-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.blogs.index') }}" class="btn btn-pink-outline btn-pink-sm">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="admin-card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <small class="text-muted d-block">Status</small>
                            <span class="badge-status {{ $blog->status }}">{{ ucfirst($blog->status) }}</span>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block">Slug</small>
                            <code>{{ $blog->slug }}</code>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <small class="text-muted d-block">Author</small>
                            <strong>{{ $blog->user->name }}</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Category</small>
                            <strong>{{ $blog->category?->name ?? 'Uncategorized' }}</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Views</small>
                            <strong>{{ number_format($blog->views) }}</strong>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <small class="text-muted d-block">Created</small>
                            <strong>{{ $blog->created_at->format('M d, Y h:i A') }}</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Published</small>
                            <strong>{{ $blog->published_at?->format('M d, Y h:i A') ?? 'Not published' }}</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Featured</small>
                            <strong>{{ $blog->is_featured ? 'Yes' : 'No' }}</strong>
                        </div>
                    </div>
                    @if($blog->tags->count() > 0)
                        <div class="mb-4">
                            <small class="text-muted d-block mb-2">Tags</small>
                            @foreach($blog->tags as $tag)
                                <span class="badge bg-secondary me-1">{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    @endif
                    <hr>
                    <div>
                        <small class="text-muted d-block mb-2">Content</small>
                        <div>{!! $blog->content !!}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5><i class="fas fa-heart me-2" style="color: var(--pink-primary);"></i> Likes ({{ $blog->likes->count() }})</h5>
                    <a href="{{ route('admin.blogs.likes', $blog) }}" class="btn btn-pink-outline btn-pink-sm">View All</a>
                </div>
                <div class="admin-card-body p-0">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($blog->likes->take(5) as $like)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($like->user->name) }}&background=ff4fa3&color=fff&size=32" class="rounded-circle" width="28" height="28">
                                                <span style="font-size: 0.85rem;">{{ $like->user->name }}</span>
                                            </div>
                                        </td>
                                        <td style="font-size: 0.8rem; color: var(--admin-text-muted);">{{ $like->created_at->diffForHumans() }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center py-3 text-muted">No likes yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="admin-card">
                <div class="admin-card-header">
                    <h5><i class="fas fa-comments me-2" style="color: var(--pink-primary);"></i> Comments ({{ $blog->comments->count() }})</h5>
                    <a href="{{ route('admin.blogs.comments', $blog) }}" class="btn btn-pink-outline btn-pink-sm">View All</a>
                </div>
                <div class="admin-card-body p-0">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Comment</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($blog->comments->take(5) as $comment)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($comment->user->name) }}&background=ff4fa3&color=fff&size=32" class="rounded-circle" width="28" height="28">
                                                <span style="font-size: 0.85rem;">{{ $comment->user->name }}</span>
                                            </div>
                                        </td>
                                        <td style="font-size: 0.85rem;">{{ Str::limit($comment->body, 50) }}</td>
                                        <td style="font-size: 0.8rem; color: var(--admin-text-muted);">{{ $comment->created_at->diffForHumans() }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-3 text-muted">No comments yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
