<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Admin\JobController;

/*
| Public routes — all users (guests & customers)
*/
Route::get('/', function () { return redirect()->route('posts.index'); });

Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');


Route::middleware('auth')->group(function () {
    
    Route::post('/posts/{post}/apply', [\App\Http\Controllers\ApplicationController::class, 'store'])->name('posts.apply');
    
    Route::get('/account', [PostController::class, 'account'])->name('account');
});


Route::middleware(['auth', 'admin'])->group(function () {
    
    Route::get('/admin/jobs', [JobController::class, 'index'])->name('admin.jobs.index');
    Route::get('/admin/jobs/create', [JobController::class, 'create'])->name('admin.jobs.create');
    Route::post('/admin/jobs', [JobController::class, 'store'])->name('admin.jobs.store');
    Route::get('/admin/jobs/{post}/edit', [JobController::class, 'edit'])->name('admin.jobs.edit');
    Route::put('/admin/jobs/{post}', [JobController::class, 'update'])->name('admin.jobs.update');
    Route::delete('/admin/jobs/{post}', [JobController::class, 'destroy'])->name('admin.jobs.destroy');

    // admin applications view
    Route::get('/admin/applications', [\App\Http\Controllers\ApplicationController::class, 'index'])->name('admin.applications.index');
});


Auth::routes();
