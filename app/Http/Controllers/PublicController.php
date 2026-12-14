<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function index(): View
    {
        $posts = Post::latest()->orderByDesc('id')->paginate(20);

        return view('welcome', compact('posts'));
    }

    public function show(Post $post): View
    {
        return view('posts.show', ['post' => $post]);
    }

    public function buttons(): View
    {
        return view('buttons');
    }
}
