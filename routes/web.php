<?php

use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::get(
    '/test-config',
    [TestController::class, 'index']
);

Route::get('/', function () {
    return view('welcome');
});
