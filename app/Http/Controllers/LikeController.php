<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Blog $blog)
    {
        if ($blog->status !== 'published') {
            abort(404);
        }

        $like = $blog->likes()->where('user_id', auth()->id())->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            $blog->likes()->create(['user_id' => auth()->id()]);
            $liked = true;
        }

        if (request()->ajax()) {
            return response()->json([
                'liked' => $liked,
                'count' => $blog->likes()->count(),
            ]);
        }

        $message = $liked ? 'You liked this post!' : 'You unliked this post.';
        return back()->with('success', $message);
    }
}
