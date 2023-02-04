<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\NewsletterController;
use App\Models\User;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Category;
use App\Http\Controllers\PostController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

require __DIR__.'/auth.php';
// services
Route::post('/newsletter' , NewsletterController::class);
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/admin-panel' , function (){
    return view('admin');
})->middleware('admin');



Route::controller(PostController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/{post}', 'show')->name('show');
    Route::get('/posts/create', 'create')->name('posts.create')->middleware('auth');
    Route::post('/posts/create', 'store')->name('posts.store')->middleware('auth');
});
Route::post('/{post}', [CommentController::class , 'store'])->name('comment.store');
Route::get('/categories/{category:shortcut}' , function (Category $category){
    return view('general.category', [
        'posts' => $category->posts,
        'category' => $category
    ]);
});

Route::get('/authors/{author:username}' , function (User $author){
    return view('general.author', [
        'author' => $author
    ]);
});
