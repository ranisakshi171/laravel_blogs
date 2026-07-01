@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon pink">
                    <i class="fas fa-newspaper"></i>
                </div>
                <div class="stat-number">{{ $totalBlogs }}</div>
                <div class="stat-label">Total Blogs</div>
                <small class="text-muted">{{ $publishedBlogs }} published, {{ $draftBlogs }} drafts</small>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-folder"></i>
                </div>
                <div class="stat-number">{{ $totalCategories }}</div>
                <div class="stat-label">Categories</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number">{{ $totalUsers }}</div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="stat-number">{{ $totalMessages }}</div>
                <div class="stat-label">Messages</div>
                <small class="text-muted">{{ $unreadMessages }} unread</small>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon pink">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-number">{{ $featuredBlogs }}</div>
                <div class="stat-label">Featured Blogs</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-tags"></i>
                </div>
                <div class="stat-number">{{ $totalTags }}</div>
                <div class="stat-label">Total Tags</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-eye"></i>
                </div>
                <div class="stat-number">{{ number_format($blogViews) }}</div>
                <div class="stat-label">Total Views</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-number">{{ $publishedBlogs }}</div>
                <div class="stat-label">Published Blogs</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5><i class="fas fa-clock me-2 text-pink" style="color: var(--pink-primary);"></i> Latest Blogs</h5>
                    <a href="{{ route('admin.blogs.create') }}" class="btn btn-pink btn-pink-sm">
                        <i class="fas fa-plus"></i> New Blog
                    </a>
                </div>
                <div class="admin-card-body p-0">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestBlogs as $blog)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if($blog->featuredImageUrl)
                                                    <img src="{{ $blog->featuredImageUrl }}" alt="" style="width: 40px; height: 30px; object-fit: cover; border-radius: 4px;">
                                                @endif
                                                <div>
                                                    <strong style="font-size: 0.85rem;">{{ Str::limit($blog->title, 40) }}</strong>
                                                    @if($blog->is_featured)
                                                        <i class="fas fa-star text-warning ms-1" style="font-size: 0.7rem;"></i>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $blog->user->name }}</td>
                                        <td>{{ $blog->category?->name ?? 'Uncategorized' }}</td>
                                        <td>
                                            <span class="badge-status {{ $blog->status }}">
                                                {{ ucfirst($blog->status) }}
                                            </span>
                                        </td>
                                        <td style="font-size: 0.85rem; color: var(--admin-text-muted);">
                                            {{ $blog->created_at->format('M d, Y') }}
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-sm" style="background: rgba(13,110,253,0.15); color: #0d6efd; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" style="display: inline;">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm" style="background: rgba(220,53,69,0.15); color: #dc3545; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;" onclick="return confirm('Delete this blog?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">No blogs yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5><i class="fas fa-users me-2" style="color: var(--pink-primary);"></i> Recent Users</h5>
                </div>
                <div class="admin-card-body p-0">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Role</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentUsers as $user)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=ff4fa3&color=fff&size=32" alt="{{ $user->name }}" class="rounded-circle" width="32" height="32">
                                                <div>
                                                    <strong style="font-size: 0.85rem;">{{ $user->name }}</strong>
                                                    <br>
                                                    <small class="text-muted" style="font-size: 0.75rem;">{{ $user->email }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge" style="background: {{ $user->isAdmin() ? 'rgba(255,79,163,0.15)' : 'rgba(13,110,253,0.15)' }}; color: {{ $user->isAdmin() ? 'var(--pink-primary)' : '#0d6efd' }};">
                                                {{ $user->role->name ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td style="font-size: 0.85rem; color: var(--admin-text-muted);">
                                            {{ $user->created_at->format('M d') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">No users yet.</td>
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
