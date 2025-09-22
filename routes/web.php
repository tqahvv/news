<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/post/{slug}', [PostController::class, 'detail'])->name('post.detail');
Route::post('/posts/{id}/comment', [PostController::class, 'comment'])->name('posts.comment');
Route::get('/category/{slug}', [PostController::class, 'listByCategory'])->name('category.posts');

Route::prefix('admin')->group(function () {
    Route::middleware(['check.auth.admin'])->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
    });
    Route::get('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::middleware(['auth.custom'])->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.pages.dashboard');
        })->name('admin.dashboard');
    });

    Route::middleware(['permission:manage_user'])->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('admin.users');
        Route::post('/user/upgrade', [UserController::class, 'upgrade']);
    });

    Route::middleware(['permission:manage_cate'])->group(function () {
        Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories');

        Route::get('/categories/add', [CategoryController::class, 'showFormAddCategory'])->name('admin.categories.add');
        Route::post('/categories/add', [CategoryController::class, 'addCategory'])->name('admin.categories.add');

        Route::post('/categories/update', [CategoryController::class, 'updateCategory']);
        Route::post('/categories/delete', [CategoryController::class, 'deleteCategory']);
    });

    Route::middleware(['permission:create_post'])->group(function () {
        Route::get('/post/add', [AdminPostController::class, 'showFormAddPost'])->name('admin.post.add');
        Route::post('/post/add', [AdminPostController::class, 'addPost'])->name('admin.post.add');

        Route::get('/post', [AdminPostController::class, 'index'])->name('admin.posts.index');
        Route::post('/post/update', [AdminPostController::class, 'updatePost']);
        Route::post('/post/delete', [AdminPostController::class, 'deletePost']);
    });
});
