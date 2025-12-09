<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // show list of posts (public — customers only)
    public function index()
    {
        $query = Post::query();

        if ($q = request('q')) {
            $query->where('title', 'like', "%{$q}%");
        }

        if ($location = request('location')) {
            $query->where('location', 'like', "%{$location}%");
        }

        if (request('salary_min') || request('salary_max')) {
            $min = request('salary_min') ?: 0;
            $max = request('salary_max') ?: 999999999;
            $query->whereBetween('salary', [(float)$min, (float)$max]);
        }

        $posts = $query->latest()->paginate(10)->withQueryString();

        return view('posts.index', compact('posts'));
    }

    // show a single post (public)
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    // account page — shows current user's applications (customers only)
    public function account()
    {
        $user = auth()->user();
        $applications = $user->applications()->with('post')->latest()->get();

        return view('account', compact('user', 'applications'));
    }
}
