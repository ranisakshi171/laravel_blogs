@extends('layouts.admin')

@section('title', 'Manage Users')
@section('page_title', 'Manage Users')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h5><i class="fas fa-users me-2" style="color: var(--pink-primary);"></i> All Users</h5>
        </div>
        <div class="admin-card-body p-0">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Blogs</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=ff4fa3&color=fff&size=32" alt="{{ $user->name }}" class="rounded-circle" width="32" height="32">
                                        <strong style="font-size: 0.85rem;">{{ $user->name }}</strong>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge" style="background: {{ $user->isAdmin() ? 'rgba(255,79,163,0.15)' : 'rgba(13,110,253,0.15)' }}; color: {{ $user->isAdmin() ? 'var(--pink-primary)' : '#0d6efd' }};">
                                        {{ $user->role->name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td><span class="badge bg-pink rounded-pill">{{ $user->blogs_count ?? 0 }}</span></td>
                                <td style="font-size: 0.85rem; color: var(--admin-text-muted);">{{ $user->created_at->format('M d, Y') }}</td>
                                <td>
                                    @if(!$user->isAdmin())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display: inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm" style="background: rgba(220,53,69,0.15); color: #dc3545; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;" onclick="return confirm('Delete this user? This cannot be undone.')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($users->hasPages())
            <div class="admin-card-body border-top pt-3">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
