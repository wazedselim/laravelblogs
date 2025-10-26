<?php

use App\Http\Middleware\UserOnly;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SettingsController;
use Illuminate\Auth\Middleware\Authenticate;
use App\Http\Controllers\DashboardController;


Route::get('/_storage-link', function () {
    $targetFolder = storage_path('app/public');
    $linkFolder   = $_SERVER['DOCUMENT_ROOT'] . '/storage';

    if (file_exists($linkFolder)) {
        return "Storage link already exists at: {$linkFolder}";
    }

    try {
        symlink($targetFolder, $linkFolder);
        return "Symlink created successfully!";
    } catch (\Throwable $e) {
        return "Failed to create symlink: " . $e->getMessage();
    }
});

/* Auth routes */
Route::get("login",             [AuthController::class,"login"])->name("login");
Route::get("register",          [AuthController::class,"register"])->name("register");
Route::post("register/user",    [AuthController::class,"registerUser"])->name("register.user");
Route::post("login/user",       [AuthController::class,"loginUser"])->name("login.user");
Route::get("logout",            [AuthController::class,"logout"])->name("logout");
Route::get("mail",              [HomeController::class,"test"])->name("mail");


/*  Admin-only routes */
Route::middleware([Authenticate::class, AdminOnly::class])->group(function () {
    Route::resource('categories', CategoryController::class);

    Route::get('admin/dashboard',           [DashboardController::class, 'admin'])->name('admin.dashboard');

    Route::get('admin/settings',            [SettingsController::class,'index'])->name('admin.settings');
    Route::post('admin/settings/update',    [SettingsController::class,'update'])->name('settings.update');

    Route::get('admin/posts',               [PostController::class,'index'])->name('admin.posts');

    // Admin users management
    Route::get('admin/users',               [UserController::class,'index'])->name('admin.users');
    Route::get('admin/user/create',         [UserController::class,'create'])->name('users.create');
    Route::post('admin/user/store',         [UserController::class,'store'])->name('users.store');
    Route::get('admin/user/edit/{user}',    [UserController::class,'edit'])->name('users.edit');
    Route::delete('admin/user/delete/{id}', [UserController::class,'destroy'])->name('users.delete');
});

/* User-only routes */
Route::middleware([Authenticate::class, UserOnly::class])->group(function () {
    Route::get('user/dashboard',    [DashboardController::class, 'user'])->name('user.dashboard');
    Route::get('user/posts',        [PostController::class,'index'])->name('users.posts');
});

/* Common routes (Admin + User) */
Route::middleware('auth')->group(function () {
    Route::get('profile',                [UserController::class,'profile'])->name('users.profile');
    Route::put('profile',                [UserController::class,'update'])->name('users.update');

    // Posts create/edit/store/update/delete (shared names)
    Route::get('post/create',            [PostController::class,'create'])->name('posts.create');
    Route::get('post/edit/{post}',       [PostController::class,'edit'])->name('posts.edit');
    Route::post('post/store',            [PostController::class,'store'])->name('posts.store');
    Route::post('post/update/{post}',    [PostController::class,'store'])->name('posts.update');
    Route::delete('post/delete/{id}',    [PostController::class,'destroy'])->name('posts.delete');

    //Comments
    Route::get('comments',               [CommentController::class,'index'])->name('comments');
    Route::delete('comments/delete/{id}',[CommentController::class,'destroy'])->name('comments.delete');

});

/* Front routes */
Route::get("/",                          [HomeController::class,"index"])->name("home");
Route::get("posts",                      [HomeController::class,"posts"])->name("posts");
Route::get("post/{slug}",                [HomeController::class,"postShow"])->name("post.details");
Route::get("category/{slug}",            [HomeController::class,"categoryPosts"])->name("category.posts");
Route::get("author/{id}",                [HomeController::class,"userPosts"])->name("user.posts");
Route::post("comment/store/{slug}",      [CommentController::class,"storeComment"])->name("comments.store")->middleware('throttle:10,1');
