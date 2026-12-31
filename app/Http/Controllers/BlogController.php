<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostComment;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::orderByDesc('published_at');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($cat = $request->query('categorie')) {
            $query->where('category_slug', $cat);
        }

        $posts = $query->paginate(10)->withQueryString();
        $popularPosts = Post::where('is_popular', true)->orderByDesc('views_count')->take(5)->get();
        $sidebarProducts = Product::where('is_bestseller', true)->take(6)->get();
        $recentReviews = Review::where('is_approved', true)->latest()->take(3)->get();

        return view('pages.blog', compact('posts', 'popularPosts', 'sidebarProducts', 'recentReviews'));
    }

    public function show(string $slug)
    {
        $post = Post::where('slug', $slug)->with('comments')->firstOrFail();
        $post->increment('views_count');

        $previousPost = Post::where('published_at', '<', $post->published_at)
            ->orderByDesc('published_at')
            ->first();
        $nextPost = Post::where('published_at', '>', $post->published_at)
            ->orderBy('published_at')
            ->first();

        $popularPosts = Post::where('id', '!=', $post->id)->orderByDesc('views_count')->take(5)->get();
        $sidebarProducts = Product::where('is_bestseller', true)->take(5)->get();

        return view('pages.blog-show', compact('post', 'popularPosts', 'sidebarProducts', 'previousPost', 'nextPost'));
    }

    public function storeComment(Request $request, string $slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'author_name' => 'required|string|max:100',
            'author_email' => 'required|email|max:150',
            'content' => 'required|string|max:1500',
        ]);

        PostComment::create([
            'post_id' => $post->id,
            'author_name' => $validated['author_name'],
            'author_email' => $validated['author_email'],
            'content' => $validated['content'],
            'is_approved' => true,
        ]);

        return back()->with('success', 'Votre commentaire a été publié avec succès !');
    }
}

