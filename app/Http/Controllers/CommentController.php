<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function create(Post $post) {
        return view('Blog-Home.posts.comment.create', ['post' => $post]);
    }
    public function store(Request $request, Post $post) {
        $data = $request->validate(
            ['comment_body' => 'required|string|max:300']
            );
        $comment = Comment::create(
            [
                'comment_body' => $data['comment_body'],
                'user_id' => Auth::user()->id,
                'post_id' => $post->id
            ]
        );

        return redirect()->back()->with('message', 'comment created!');
    }
    public function edit(Post $post, Comment $comment) {
        return view('blog-home.posts.comment.edit',
         [
            'post' => $post,
            'comment' => $comment,
            ]
        );
    }
    public function update(Request $request, Post $post, Comment $comment) {
        $data = $request->validate(
            [
                'comment_body' => 'required|string|max:300',
            ]
        );
        $comment->update(
            [
                'comment_body' => $data['comment_body'],
                'user_id' => $comment->user_id,
                'post_id' => $post->id,
            ]
        );
        return redirect()->back()->with('message', 'Comment Update ');
    }
    public function destroy(Request $request, ?Post $post, Comment $comment) {
        $comment->delete();
        return redirect()->route('BlogHome.posts.show'
            , ['post' => $post ])->with('message', 'You removed Your Comment.');
    }
}
