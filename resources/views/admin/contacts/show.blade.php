@extends('layouts.admin')

@section('title', 'Message from ' . $contact->name)
@section('page_title', 'Message Details')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h5><i class="fas fa-envelope me-2" style="color: var(--pink-primary);"></i> Message #{{ $contact->id }}</h5>
            <a href="{{ route('admin.contacts.index') }}" class="btn btn-pink-outline btn-pink-sm">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
        <div class="admin-card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <p><strong>Name:</strong> {{ $contact->name }}</p>
                    <p><strong>Email:</strong> <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Subject:</strong> {{ $contact->subject }}</p>
                    <p><strong>Date:</strong> {{ $contact->created_at?->format('F d, Y h:i A') ?? 'N/A' }}</p>
                    <p>
                        <strong>Status:</strong>
                        @if($contact->is_read)
                            <span class="badge" style="background: rgba(25,135,84,0.15); color: #198754;">Read</span>
                        @else
                            <span class="badge" style="background: rgba(255,193,7,0.15); color: #ffc107;">New</span>
                        @endif
                    </p>
                </div>
            </div>
            <hr style="border-color: var(--admin-border);">
            <h6 class="fw-bold mb-3">Message:</h6>
            <div style="background: var(--admin-surface-2); padding: 20px; border-radius: var(--radius-sm); line-height: 1.8;">
                {{ $contact->message }}
            </div>
            <div class="mt-4 d-flex gap-2">
                <form action="/admin/contacts/{{ $contact->id }}" method="POST" style="display: inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn" style="background: rgba(220,53,69,0.15); color: #dc3545; border: 1px solid rgba(220,53,69,0.3); border-radius: 50px;" onclick="return confirm('Delete this message?')">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
