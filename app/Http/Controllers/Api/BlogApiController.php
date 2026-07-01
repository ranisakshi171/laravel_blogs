<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class BlogApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::with(['user', 'category', 'tags'])->published();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', Category::where('slug', $request->category)->value('id'));
        }

        if ($request->filled('tag')) {
            $tag = Tag::where('slug', $request->tag)->first();
            if ($tag) {
                $query->whereHas('tags', fn($q) => $q->where('tags.id', $tag->id));
            }
        }

        if ($request->boolean('featured')) {
            $query->featured();
        }

        $perPage = min((int) $request->input('per_page', 12), 50);
        $blogs = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $blogs->items(),
            'pagination' => [
                'current_page' => $blogs->currentPage(),
                'last_page' => $blogs->lastPage(),
                'per_page' => $blogs->perPage(),
                'total' => $blogs->total(),
                'has_more_pages' => $blogs->hasMorePages(),
            ],
        ]);
    }

    public function show($slug)
    {
        $blog = Blog::with(['user', 'category', 'tags'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $blog->increment('views');

        return response()->json([
            'success' => true,
            'data' => $blog,
        ]);
    }

    public function categories()
    {
        $categories = Category::withCount(['blogs' => fn($q) => $q->published()])->get();

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    public function tags()
    {
        $tags = Tag::withCount('blogs')->get();

        return response()->json([
            'success' => true,
            'data' => $tags,
        ]);
    }
}
