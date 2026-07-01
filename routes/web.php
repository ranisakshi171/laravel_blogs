<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AdminActivityController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminTagController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FrontendBlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/blogs', [FrontendBlogController::class, 'index'])->name('blogs.index');
Route::get('/blog/{blog}', [FrontendBlogController::class, 'show'])->name('blogs.show');
Route::get('/category/{category}', [FrontendBlogController::class, 'category'])->name('blogs.category');
Route::get('/tag/{tag}', [FrontendBlogController::class, 'tag'])->name('blogs.tag');
Route::get('/search', [FrontendBlogController::class, 'search'])->name('blogs.search');

Route::middleware('auth')->group(function () {
    Route::post('/blog/{blog}/like', [LikeController::class, 'toggle'])->name('blogs.like');
    Route::post('/blog/{blog}/comment', [CommentController::class, 'store'])->name('blogs.comment.store');
    Route::delete('/blog/{blog}/comment/{comment}', [CommentController::class, 'destroy'])->name('blogs.comment.destroy');
});

Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('blogs', AdminBlogController::class);
    Route::get('/blogs/{blog}/likes', [AdminBlogController::class, 'likes'])->name('blogs.likes');
    Route::get('/blogs/{blog}/comments', [AdminBlogController::class, 'comments'])->name('blogs.comments');
    Route::resource('categories', AdminCategoryController::class)->except(['show', 'create', 'edit']);
    Route::resource('tags', AdminTagController::class)->except(['show', 'create', 'edit']);
    Route::resource('users', AdminUserController::class)->only(['index', 'destroy']);
    Route::resource('contacts', AdminContactController::class)->only(['index', 'show', 'destroy']);
    Route::get('/activity', [AdminActivityController::class, 'index'])->name('activity.index');
    Route::get('/activity/{user}', [AdminActivityController::class, 'show'])->name('activity.show');
});

require __DIR__.'/auth.php';
