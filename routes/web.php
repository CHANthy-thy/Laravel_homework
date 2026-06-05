<?php
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MovieController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/user', [UserController::class, 'index']) 
    ->name('user.index');
Route::get('/customers', [CustomerController::class,'index']) 
    ->name('customer.index');
Route::get('/movies', [MovieController::class,'index'])
    ->name('movies.index');
Route::get('/users/{username}/{email}', [UserController::class, 'show'])
    ->name('user.show');
Route::get('/user/{id}', [UserController::class, 'showById'])
    ->name('user.show.by-id');


// Categories routes:
Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');
Route::get('/categories/create', [CategoryController::class, 'create'])
    ->name('categories.create');
Route::post('/categories/store', [CategoryController::class, 'store'])
    ->name('categories.store');
Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])
    ->name('categories.edit');
Route::put('/categories/{id}', [CategoryController::class, 'update'])
    ->name('categories.update');
Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])
    ->name('categories.destroy');

