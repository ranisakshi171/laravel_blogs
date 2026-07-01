<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalBlogs = Blog::count();
        $totalCategories = Category::count();
        $totalUsers = User::count();
        $totalMessages = ContactMessage::count();
        $publishedBlogs = Blog::where('status', 'published')->count();
        $draftBlogs = Blog::where('status', 'draft')->count();
        $featuredBlogs = Blog::where('is_featured', true)->count();
        $unreadMessages = ContactMessage::where('is_read', false)->count();

        $latestBlogs = Blog::with(['user', 'category'])
            ->latest()
            ->take(5)
            ->get();

        $recentUsers = User::with('role')
            ->latest()
            ->take(5)
            ->get();

        $blogViews = Blog::sum('views');
        $totalTags = \App\Models\Tag::count();

        return view('admin.dashboard', compact(
            'totalBlogs', 'totalCategories', 'totalUsers', 'totalMessages',
            'publishedBlogs', 'draftBlogs', 'featuredBlogs', 'unreadMessages',
            'latestBlogs', 'recentUsers', 'blogViews', 'totalTags'
        ));
    }
}
