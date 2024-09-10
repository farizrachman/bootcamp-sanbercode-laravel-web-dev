<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BooksController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'home']);
Route::get('/dashboard', [HomeController::class, 'dashboard']);
Route::get('/daftar', [AuthController::class, 'daftar']);
Route::post('/home', [AuthController::class, 'home']);

Route::get('/table', function(){
    return view('page.table');
});

Route::get('/data-tables', function(){
    return view('page.data-tables');
});



Route::middleware(['auth'])->group(function () {
    // CRUD Categories
Route::resource('/category', CategoryController::class);
});

// // create data
// Route::get('/category/create', [CategoryController::class, 'create']);
// Route::post('/category', [CategoryController::class, 'store']);

// // read data
// Route::get('/category', [CategoryController::class, 'index']);

// // update data
// Route::get('/category/{id}', [CategoryController::class, 'show']);
// Route::get('/category/{id}/edit', [CategoryController::class, 'edit']);
// Route::put('/category/{id}', [CategoryController::class, 'update']);

// // // delete data
// Route::delete('/category/{id}', [CategoryController::class, 'destroy']);


// CRUD Books
Route::resource('/books', BooksController::class);
Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
