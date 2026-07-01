<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminActivityController extends Controller
{
    public function index()
    {
        $users = User::with(['likes.blog', 'comments.blog'])
            ->where(function ($q) {
                $q->whereHas('likes')->orWhereHas('comments');
            })
            ->latest()
            ->paginate(20);

        return view('admin.activity.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['likes.blog', 'comments.blog']);
        return view('admin.activity.show', compact('user'));
    }
}
