@extends('layouts.admin')

@section('title', 'Likes - ' . $blog->title)
@section('page_title', 'Likes for: ' . Str::limit($blog->title, 50))

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h5><i class="fas fa-heart me-2" style="color: var(--pink-primary);"></i> All Likes ({{ $blog->likes->count() }})</h5>
            <a href="{{ route('admin.blogs.show', $blog) }}" class="btn btn-pink-outline btn-pink-sm">
                <i class="fas fa-arrow-left"></i> Back to Blog
            </a>
        </div>
        <div class="admin-card-body p-0">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($blog->likes as $index => $like)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($like->user->name) }}&background=ff4fa3&color=fff&size=32" class="rounded-circle" width="32" height="32">
                                        <strong style="font-size: 0.85rem;">{{ $like->user->name }}</strong>
                                    </div>
                                </td>
                                <td>{{ $like->user->email }}</td>
                                <td style="font-size: 0.85rem; color: var(--admin-text-muted);">{{ $like->created_at->format('M d, Y h:i A') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No likes yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
