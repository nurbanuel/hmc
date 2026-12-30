<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('site.posts.index', ['posts' => Post::published()->paginate(9)]);
    }

    public function show(string $slug): View
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();

        return view('site.posts.show', [
            'post' => $post,
            'others' => Post::published()->whereKeyNot($post->id)->limit(3)->get(),
        ]);
    }
}
