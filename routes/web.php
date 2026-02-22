<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BlogHomeController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\YourCommentController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('BlogHome.posts.index');
});




Route::prefix('/Blog-Home')->name('BlogHome.')->group(function() {

    Route::get('/posts', [BlogHomeController::class, 'index'])
    ->name('posts.index');

    Route::get('/posts/{post}', [BlogHomeController::class, 'show'])
    ->name('posts.show');

    Route::get('/posts/{post}/comment', [CommentController::class, 'create'])
    ->middleware('auth')->name('comment.create');

    Route::post('/posts/{post}/comment', [CommentController::class, 'store'])
    ->middleware('auth')->name('comment.store');

    Route::get('/posts/{post}/comment/{comment}/edit', [CommentController::class, 'edit'])
    ->middleware('auth')->name('comment.edit');

    Route::put('/posts/{post}/comment/{comment}', [CommentController::class, 'update'])
    ->middleware('auth')->name('comment.update');

    Route::delete('/posts/{post}/comment/{comment}', [ CommentController::class,'destroy'])
    ->middleware('auth')->name('comment.destroy');
});

Route::middleware('auth')->group(function() {
    Route::get('/Your-comments', [YourCommentController::class, 'index'])
    ->name('yourComments.index');
    Route::delete('/Your-comments/{comment}', [YourCommentController::class, 'destroy'])
    ->name('yourComments.destroy');

    Route::get('/Your-comments/{comment}/edit', [YourCommentController::class, 'edit'])
    ->name('yourComments.edit');

    Route::put('/Your-comments/{comment}', [YourCommentController::class, 'update'])
    ->name('yourComments.update');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('/posts', PostController::class)
->middleware('auth');//->role('viewAny,post');



Route::middleware(['auth', 'role:admin'])->name('admin.')
->prefix('/admin')->group(function(){

    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::post('/roles/{role}/permissions', [RoleController::class, 'assignPermissions'])
    ->name('roles.permissions');
    Route::resource('/roles', RoleController::class);
    Route::resource('/permissions', PermissionController::class);
    Route::resource('/users', UserController::class);

});

Route::fallback(function() {
    return view('404');
});


require __DIR__.'/auth.php';
