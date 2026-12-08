<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/login', function(){
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class,'login']);

Route::get('/dashboard', function (){
    return view('dashboard');
}) ->middleware('auth');

Route::post('/logout',[
    AuthController::class,'logout'
])->middleware('auth');
