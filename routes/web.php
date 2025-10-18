<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\ArticleController;

Route::prefix('api')->group(function () {
    Route::get('/articles', [ArticleController::class, 'index']);
});
