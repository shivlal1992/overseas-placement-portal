<?php
use Illuminate\Support\Facades\Route;

// health check (should ALWAYS be 200 if PHP + routing are OK)
Route::get('/ping', fn() => response('pong', 200)->header('Content-Type','text/plain'));

// the real admin route (controller)
Route::get('/admin', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
