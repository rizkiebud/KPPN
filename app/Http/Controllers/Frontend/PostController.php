<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::published()->with('author');

        // Filter by category if provided
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        $posts = $query->latest('published_at')->paginate(9);
        $featuredPosts = Post::published()->where('is_featured', true)->take(3)->get();
        $categories = Post::published()->distinct()->pluck('category')->filter();

        return view('frontend.blog', compact('posts', 'featuredPosts', 'categories'));
    }

    public function show($slug)
    {
        $post = Post::where('slug', $slug)
            ->where('is_published', true)
            ->with('author')
            ->firstOrFail();

        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->where('category', $post->category)
            ->take(3)
            ->get();

        return view('frontend.blog-detail', compact('post', 'relatedPosts'));
    }
}
