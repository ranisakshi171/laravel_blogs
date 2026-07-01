@extends('layouts.admin')

@section('title', 'Contact Messages')
@section('page_title', 'Contact Messages')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h5><i class="fas fa-envelope me-2" style="color: var(--pink-primary);"></i> All Messages</h5>
        </div>
        <div class="admin-card-body p-0">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($messages as $msg)
                            <tr style="{{ !$msg->is_read ? 'font-weight: 600;' : '' }}">
                                <td>{{ $msg->id }}</td>
                                <td>{{ $msg->name }}</td>
                                <td>{{ $msg->email }}</td>
                                <td>{{ Str::limit($msg->subject, 40) }}</td>
                                <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ Str::limit($msg->message, 80) }}</td>
                                <td>
                                    @if($msg->is_read)
                                        <span class="badge" style="background: rgba(25,135,84,0.15); color: #198754;">Read</span>
                                    @else
                                        <span class="badge" style="background: rgba(255,193,7,0.15); color: #ffc107;">New</span>
                                    @endif
                                </td>
                                <td style="font-size: 0.85rem; color: var(--admin-text-muted);">{{ $msg->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    <form action="{{ route('admin.contacts.destroy', $msg) }}" method="POST" style="display: inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm" style="background: rgba(220,53,69,0.15); color: #dc3545; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;" onclick="return confirm('Delete this message?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">No messages yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($messages->hasPages())
            <div class="admin-card-body border-top pt-3">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
@endsection
