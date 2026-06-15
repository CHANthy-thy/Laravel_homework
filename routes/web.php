<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'Welcome to Laravel Product CRUD API',
        'framework_version' => app()->version(),
        'environment' => app()->environment()
    ]);
});

