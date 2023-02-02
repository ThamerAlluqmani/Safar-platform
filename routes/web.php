<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\NewsletterController;
use App\Models\University;
use App\Models\User;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Club;
use App\Http\Controllers\ActivityController;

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

Route::get('/', [ActivityController::class , 'index'])->name('home');
Route::get('/{activity}', [ActivityController::class , 'show'])->name('show');
Route::post('/{activity}', [CommentController::class , 'store'])->name('comment.store');

Route::get('/clubs/{club:shortcut}' , function (Club $club){
    return view('general.club', [
        'activities' => $club->activities,
        'club' => $club
    ]);
});

Route::get('/universities/{university:shortcut}' , function (University $university){
    return view('general.university', [
        'clubs' => $university->clubs,
        'university' => $university
    ]);
});
Route::get('/authors/{author:username}' , function (User $author){
    return view('general.author', [
        'author' => $author
    ]);
});
