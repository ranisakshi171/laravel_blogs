@extends('layouts.admin')

@section('title', 'Manage Blogs')
@section('page_title', 'Manage Blogs')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <div class="d-flex flex-wrap gap-3 align-items-center">
                <form action="{{ route('admin.blogs.index') }}" method="GET" class="d-flex flex-wrap gap-2 align-items-center">
                    <div class="input-group" style="max-width: 300px;">
                        <input type="text" name="search" class="form-control" placeholder="Search blogs..." value="{{ request('search') }}">
                        <button class="btn btn-pink btn-pink-sm" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <select name="status" class="form-select" style="max-width: 140px;" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                    <select name="category" class="form-select" style="max-width: 160px;" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @if(request()->anyFilled(['search', 'status', 'category']))
                        <a href="{{ route('admin.blogs.index') }}" class="btn btn-pink-outline btn-pink-sm">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    @endif
                </form>
            </div>
            <a href="{{ route('admin.blogs.create') }}" class="btn btn-pink btn-pink-sm">
                <i class="fas fa-plus"></i> New Blog
            </a>
        </div>
        <div class="admin-card-body p-0">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Views</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($blogs as $blog)
                            <tr>
                                <td>
                                    <img src="{{ $blog->featuredImageUrl ?? "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='50' height='35' viewBox='0 0 50 35'%3E%3Crect width='50' height='35' fill='%23333'/%3E%3Ctext x='25' y='20' font-size='10' text-anchor='middle' fill='%23666'%3ENoImg%3C/text%3E%3C/svg%3E" }}" alt="">
                                </td>
                                <td>
                                    <div>
                                        <strong style="font-size: 0.85rem;">{{ Str::limit($blog->title, 50) }}</strong>
                                        @if($blog->is_featured)
                                            <i class="fas fa-star text-warning ms-1" style="font-size: 0.7rem;"></i>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $blog->user->name }}</td>
                                <td>{{ $blog->category?->name ?? '-' }}</td>
                                <td>
                                    <span class="badge-status {{ $blog->status }}">
                                        {{ ucfirst($blog->status) }}
                                    </span>
                                </td>
                                <td>{{ number_format($blog->views) }}</td>
                                <td style="font-size: 0.85rem; color: var(--admin-text-muted);">
                                    {{ $blog->created_at->format('M d, Y') }}
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.blogs.show', $blog) }}" class="btn btn-sm" style="background: rgba(13,110,253,0.15); color: #0d6efd; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;" title="View Details">
                                            <i class="fas fa-info-circle"></i>
                                        </a>
                                        <a href="{{ route('blogs.show', $blog) }}" target="_blank" class="btn btn-sm" style="background: rgba(13,110,253,0.15); color: #0d6efd; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;" title="Preview">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-sm" style="background: rgba(255,193,7,0.15); color: #ffc107; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" style="display: inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm" style="background: rgba(220,53,69,0.15); color: #dc3545; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;" onclick="return confirm('Delete this blog? This action cannot be undone.')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fas fa-newspaper fa-2x mb-2 d-block"></i>
                                    No blogs found.
                                    <br>
                                    <a href="{{ route('admin.blogs.create') }}" class="btn btn-pink btn-pink-sm mt-2">Create First Blog</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($blogs->hasPages())
            <div class="admin-card-body border-top pt-3">
                {{ $blogs->links() }}
            </div>
        @endif
    </div>
@endsection
