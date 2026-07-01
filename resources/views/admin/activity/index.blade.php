@extends('layouts.admin')

@section('title', 'User Activity')
@section('page_title', 'User Activity')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h5><i class="fas fa-chart-line me-2" style="color: var(--pink-primary);"></i> User Likes &amp; Comments</h5>
        </div>
        <div class="admin-card-body p-0">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Likes</th>
                            <th>Comments</th>
                            <th>Last Activity</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=ff4fa3&color=fff&size=32" class="rounded-circle" width="32" height="32">
                                        <strong style="font-size: 0.85rem;">{{ $user->name }}</strong>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge" style="background: rgba(255,79,163,0.15); color: var(--pink-primary);">{{ $user->likes->count() }}</span>
                                </td>
                                <td>
                                    <span class="badge" style="background: rgba(13,110,253,0.15); color: #0d6efd;">{{ $user->comments->count() }}</span>
                                </td>
                                <td style="font-size: 0.85rem; color: var(--admin-text-muted);">
                                    @php
                                        $lastActivity = collect([$user->likes->max('created_at'), $user->comments->max('created_at')])->filter()->max();
                                    @endphp
                                    {{ $lastActivity ? \Carbon\Carbon::parse($lastActivity)->diffForHumans() : 'N/A' }}
                                </td>
                                <td>
                                    <a href="{{ route('admin.activity.show', $user) }}" class="btn btn-sm" style="background: rgba(13,110,253,0.15); color: #0d6efd; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No user activity yet.</td>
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
