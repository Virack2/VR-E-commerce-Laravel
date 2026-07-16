<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

use App\Http\Controllers\LanguageController;
use App\Http\Controllers\CategoryController;

// Route::get('/', function () {
//     return view('Layout.layout');
// });

Route::get('/', function () {
    return redirect('/' . app()->getLocale());
});

//Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

Route::prefix('{locale}')
    ->middleware(['setlocale'])
    ->group(function () {
        Route::get('/', function () {
            return view('Layout.layout');
        })->name('home');
        
        Route::resource('categories', CategoryController::class)->except(['show']);
        // Routes ផ្សេងទៀតរបស់អ្នកទាំងអស់ដាក់នៅទីនេះ
        // Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        // Route::resource('categories', CategoryController::class);
    });
