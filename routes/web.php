<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ログインしている人のみアクセスできるメモのルート
Route::middleware(['auth'])->group(function () {
    Route::get('/memos', [MemoController::class, 'index']);
    Route::post('/memos', [MemoController::class, 'store']);
    Route::delete('/memos/{id}', [MemoController::class, 'destroy']);
    Route::get('/memos/{id}/edit', [MemoController::class, 'edit']);
    Route::put('/memos/{id}', [MemoController::class, 'update']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';