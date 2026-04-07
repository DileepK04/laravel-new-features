<?php

use App\Http\Controllers\Web\BlogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // return 'abc';
    return view('welcome');
});


Route::resource('blogs',BlogController::class);
Route::post('blogs/{blog}/toggle-status', [BlogController::class, 'toggleStatus'])->name('blogs.toggleStatus');
Route::get('blogs/{blog}/ajax-edit', [BlogController::class, 'ajaxEdit'])->name('blogs.ajaxEdit');
