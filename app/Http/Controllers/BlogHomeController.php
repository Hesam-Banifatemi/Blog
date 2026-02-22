<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BlogHomeController extends Controller
{
    public function index() {
        $posts = Post::latest()->with('user')->paginate(5);
        return view('Blog-Home.posts.index', ['posts' => $posts]);
    }
    public function show(Post $post) {
        $comments = $post->comments()->latest()->get();
        return view('Blog-Home.posts.show', ['post' => $post, 'comments' => $comments]);
    }
}

