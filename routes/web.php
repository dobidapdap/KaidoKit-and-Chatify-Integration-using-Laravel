<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/{slug}', [App\Http\Controllers\PageController::class, 'show'])->name('page.show');