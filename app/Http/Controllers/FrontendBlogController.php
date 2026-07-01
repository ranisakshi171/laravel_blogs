<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;

class FrontendBlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::with(['user', 'category', 'tags'])
            ->published()
            ->latest()
            ->paginate(9);

        $categories = Category::withCount('blogs')->get();
        $tags = Tag::withCount('blogs')->get();
        $featuredBlogs = Blog::published()->featured()->latest()->take(4)->get();

        return view('blogs.index', compact('blogs', 'categories', 'tags', 'featuredBlogs'));
    }

    public function show(Blog $blog)
    {
        if ($blog->status !== 'published') {
            abort(404);
        }

        $blog->increment('views');

        $relatedBlogs = Blog::with(['user', 'category', 'tags'])
            ->published()
            ->where('category_id', $blog->category_id)
            ->where('id', '!=', $blog->id)
            ->latest()
            ->take(3)
            ->get();

        $recentBlogs = Blog::published()
            ->where('id', '!=', $blog->id)
            ->latest()
            ->take(4)
            ->get();

        return view('blogs.show', compact('blog', 'relatedBlogs', 'recentBlogs'));
    }

    public function category(Category $category)
    {
        $blogs = Blog::with(['user', 'category', 'tags'])
            ->published()
            ->where('category_id', $category->id)
            ->latest()
            ->paginate(9);

        $categories = Category::withCount('blogs')->get();
        $tags = Tag::withCount('blogs')->get();

        return view('blogs.index', compact('blogs', 'categories', 'tags'))
            ->with('selectedCategory', $category);
    }

    public function tag(Tag $tag)
    {
        $blogs = $tag->blogs()
            ->with(['user', 'category', 'tags'])
            ->published()
            ->latest()
            ->paginate(9);

        $categories = Category::withCount('blogs')->get();
        $tags = Tag::withCount('blogs')->get();

        return view('blogs.index', compact('blogs', 'categories', 'tags'))
            ->with('selectedTag', $tag);
    }

    public function search()
    {
        $keyword = request('q');
        $blogs = Blog::with(['user', 'category', 'tags'])
            ->published()
            ->where(function ($query) use ($keyword) {
                $query->where('title', 'like', "%{$keyword}%")
                    ->orWhere('short_description', 'like', "%{$keyword}%")
                    ->orWhere('content', 'like', "%{$keyword}%");
            })
            ->latest()
            ->paginate(9);

        if (request()->ajax()) {
            $results = $blogs->map(function ($blog) {
                return [
                    'slug' => $blog->slug,
                    'title' => $blog->title,
                    'featured_image_url' => $blog->featuredImageUrl,
                    'category_name' => $blog->category?->name ?? 'Uncategorized',
                    'published_at' => $blog->published_at?->format('M d, Y'),
                ];
            });

            return response()->json(['results' => $results]);
        }

        $categories = Category::withCount('blogs')->get();
        $tags = Tag::withCount('blogs')->get();

        return view('blogs.index', compact('blogs', 'categories', 'tags'))
            ->with('searchKeyword', $keyword);
    }
}
