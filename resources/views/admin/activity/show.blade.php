@extends('layouts.admin')

@section('title', 'Activity - ' . $user->name)
@section('page_title', 'Activity: ' . $user->name)

@section('content')
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5><i class="fas fa-heart me-2" style="color: var(--pink-primary);"></i> Likes ({{ $user->likes->count() }})</h5>
                    <a href="{{ route('admin.activity.index') }}" class="btn btn-pink-outline btn-pink-sm">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
                <div class="admin-card-body p-0">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Blog</th>
                                    <th>Date &amp; Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($user->likes as $like)
                                    <tr>
                                        <td>
                                            <a href="{{ route('blogs.show', $like->blog) }}" target="_blank" style="font-size: 0.85rem;">
                                                {{ Str::limit($like->blog->title, 50) }}
                                            </a>
                                        </td>
                                        <td style="font-size: 0.85rem; color: var(--admin-text-muted);">
                                            {{ $like->created_at->format('M d, Y h:i A') }}
                                            <br>
                                            <small>{{ $like->created_at->diffForHumans() }}</small>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center py-4 text-muted">No likes yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5><i class="fas fa-comments me-2" style="color: var(--pink-primary);"></i> Comments ({{ $user->comments->count() }})</h5>
                </div>
                <div class="admin-card-body p-0">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Blog</th>
                                    <th>Comment</th>
                                    <th>Date &amp; Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($user->comments as $comment)
                                    <tr>
                                        <td>
                                            <a href="{{ route('blogs.show', $comment->blog) }}" target="_blank" style="font-size: 0.85rem;">
                                                {{ Str::limit($comment->blog->title, 40) }}
                                            </a>
                                        </td>
                                        <td style="font-size: 0.85rem;">{{ Str::limit($comment->body, 40) }}</td>
                                        <td style="font-size: 0.85rem; color: var(--admin-text-muted);">
                                            {{ $comment->created_at->format('M d, Y h:i A') }}
                                            <br>
                                            <small>{{ $comment->created_at->diffForHumans() }}</small>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">No comments yet.</td>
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
