<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $featuredBlogs = Blog::with(['user', 'category', 'tags'])
            ->published()
            ->featured()
            ->latest()
            ->take(3)
            ->get();

        $latestBlogs = Blog::with(['user', 'category', 'tags'])
            ->published()
            ->latest()
            ->take(6)
            ->get();

        $categories = Category::withCount('blogs')->get();

        return view('home', compact('featuredBlogs', 'latestBlogs', 'categories'));
    }
}
