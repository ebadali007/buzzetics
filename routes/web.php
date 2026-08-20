<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Models\Blog;

// Public blog listing
Route::get('/blog', function () {
    $blogs = Blog::latest()->get();
    return view('blog', compact('blogs'));
});

Route::get('/blog.html', function () {
    $blogs = Blog::latest()->get();
    return view('blog', compact('blogs'));
});

// Public dynamic blog detail
Route::get('/blog/{slug}', function ($slug) {
    $blog = Blog::where('slug', $slug)->firstOrFail();
    return view('blog-detail', compact('blog'));
});

// Admin Panel Routes
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login']);
    
    Route::middleware(['admin.auth'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
        Route::post('/blogs', [AdminController::class, 'storeBlog'])->name('admin.blogs.store');
        Route::delete('/blogs/{id}', [AdminController::class, 'deleteBlog'])->name('admin.blogs.delete');
    });
});

Route::get('/', function () {
    return view('index');
});

Route::get('/{page}', function ($page) {
    $page = str_replace('.html', '', $page);
    
    if (view()->exists($page)) {
        return view($page);
    }
    
    abort(404);
})->where('page', '.*');
