<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class YourCommentController extends Controller
{
    public function index(Request $request) {
            $user = Auth::user();
            $post = $user->posts;
            $comments = $user->comments;
            return view('Your-comments.index',
                ['comments' =>$user->comments, 'posts' => $user->posts]
            );
    }
    public function destroy(Comment $comment) {
        $comment->delete();
        return redirect()->back()->with('message', 'comment deleted.');
    }
    public function edit(Comment $comment) {
        $post = $comment->load('post')->get();
        return view('Your-comments.edit', [
            'comment' => $comment,
            'post' => $post,
            ]
        );
    }
    public function update(Post $post, Comment $comment, Request $request) {
        $data = $request->validate([
            'comment_body' => 'required|string|max:300'
        ]);
        $comment->update([
            'comment_body' => $data['comment_body'],
            'user_id' => $comment->user_id,
            'post_id' => $comment->post_id
        ]);
        return redirect()->back()->with('message', 'comment updated');
    }
}
