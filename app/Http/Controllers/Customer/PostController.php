<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $type = request('type', 'recipe');
        $posts = Post::query()->published()->ofType($type)->with('author')->latest('published_at')->paginate(9);
        $featured = Post::query()->published()->featured()->latest('published_at')->take(3)->get();

        return view('posts.index', compact('posts', 'featured', 'type'));
    }

    public function show(Post $post)
    {
        abort_unless($post->status === 'published', 404);
        $post->increment('views_count');
        $post->load('author');
        $related = Post::query()->published()->ofType($post->type)->whereKeyNot($post->id)->latest('published_at')->take(3)->get();

        return view('posts.show', compact('post', 'related'));
    }
}
