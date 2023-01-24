<?php

use App\Models\University;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Database\Query\Builder;
use \App\Models\Activity;
use \App\Models\Club;
use \App\Http\Controllers\ActivityController;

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

Route::get('/', [ActivityController::class , 'index'])->name('home');
Route::get('/{activity}', [ActivityController::class , 'show'])->name('show');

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
