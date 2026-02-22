<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class PostController extends Controller
{
    public function index(Request $request) {
        if($request->user()->cannot('viewAny', Post::class)) {
            abort(403);
        }
        $posts = Post::paginate(8);
        return view('posts.index', ['posts' => $posts]);
    }
    public function create(Request $request) {
        if( $request->user()->cannot('create', Post::class) ) {
            abort(403);
        }
        return view('posts.create');
    }
    public function store(Request $request) {
        if( $request->user()->cannot('create', Post::class) ) {
            abort(403);
        }
        $data = $request->validate([
            'title' => 'required|string|max:30|min:3',
            'body' => 'required|string|min:5|max:400',
            'image' => [  File::image(['png', 'jpeg'])
            ->max('3mb'), 'nullable',] //? validating type of image format
        ]);
        if( $request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');

            Post::create([
                'title' => $data['title'],
                'body' => $data['body'],
                'user_id' => Auth::id(),
                'image' => $path,//?i want adress not this! $data['image']
            ]);
        } else {
            Post::create([
                'title' => $data['title'],
                'body' => $data['body'],
                'user_id' => Auth::id(),
                'image' => null,//?i want adress not this! $data['image']
            ]);
        }

        return redirect()->back()->with('message', 'Post Created Successfully');
    }
    public function edit(Request $request, Post $post) {
        if( $request->user()->cannot('update', $post)) {
            abort(403);
        }
        return view('posts.edit', ['post' => $post]);
    }
    public function update(Request $request, Post $post) {
        if( $request->user()->cannot('update', $post)) {
            abort(403);
        }
        $data = $request->validate([
            'title' => 'required|string|max:30|min:3',
            'body' => 'required|string|min:5|max:400',
            'image' => [ 'nullable', File::image(['png', 'jpeg'])
            ->max('3mb')],
        ]);

        if( $request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $path = $request->file('image')->store('posts', 'public');

            $post->update([
                    'title' => $data['title'],
                    'body' => $data['body'],
                    'image' => $path
            ]);
        } else {
            $post->update([
                    'title' => $data['title'],
                    'body' => $data['body'],
                    'image' => $post?->image
            ]);
        }
        return redirect()->back()
         ->with('message', 'The Post is Updated!');
    }
}
