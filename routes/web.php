<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ThreadController;
use Illuminate\Support\Facades\Route;
use App\Http\Livewire\ShowThreads;

Route::get('/', ShowThreads::class)
    ->middleware('auth')
    ->name('dashboard');

Route::get('/threads/create', [ThreadController::class, 'create'])
    ->middleware('auth')
    ->name('threads.create');

Route::post('/threads', [ThreadController::class, 'store'])
    ->middleware('auth')
    ->name('threads.store');

Route::get('/threads/{thread}/edit', [ThreadController::class, 'edit'])
    ->middleware('auth')
    ->name('threads.edit');

Route::patch('/threads/{thread}', [ThreadController::class, 'update'])
    ->middleware('auth')
    ->name('threads.update');

Route::get('/thread/{thread}', \App\Http\Livewire\ShowThread::class)
    ->middleware('auth')
    ->name('thread');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
