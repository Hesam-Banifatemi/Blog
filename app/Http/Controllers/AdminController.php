<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index() {
        $users_count = DB::table('users')->count('id');
        $posts_count = DB::table('posts')->count('id');
        $comments_count = DB::table('comments')->count('id');
        $users = User::pluck('name');
        return view('admin.index', [
            'users_count' => $users_count,
            'posts_count' => $posts_count,
            'comments_count' => $comments_count,
            'users' => $users,
        ]);
    }
}
