@extends('layouts.admin')

@section('title', 'Comments - ' . $blog->title)
@section('page_title', 'Comments for: ' . Str::limit($blog->title, 50))

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h5><i class="fas fa-comments me-2" style="color: var(--pink-primary);"></i> All Comments ({{ $blog->comments->count() }})</h5>
            <a href="{{ route('admin.blogs.show', $blog) }}" class="btn btn-pink-outline btn-pink-sm">
                <i class="fas fa-arrow-left"></i> Back to Blog
            </a>
        </div>
        <div class="admin-card-body">
            @forelse($blog->comments as $comment)
                <div class="d-flex gap-3 mb-4 pb-3 border-bottom" style="border-color: var(--admin-border) !important;">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($comment->user->name) }}&background=ff4fa3&color=fff&size=40" class="rounded-circle" width="40" height="40">
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong style="font-size: 0.9rem;">{{ $comment->user->name }}</strong>
                            <small class="text-muted">{{ $comment->created_at->format('M d, Y h:i A') }}</small>
                        </div>
                        <p class="mb-0 mt-1" style="font-size: 0.9rem;">{{ $comment->body }}</p>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted py-4 mb-0">No comments yet.</p>
            @endforelse
        </div>
    </div>
@endsection
