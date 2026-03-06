<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [PageController::class, 'tasks'])->name('tasks');
Route::post('/tasks', [PageController::class, 'store'])->name('tasks.store');
Route::delete('/tasks/{id}', [PageController::class, 'destroy'])->name('tasks.destroy');
Route::patch('/tasks/{id}/complete', [PageController::class, 'complete'])->name('tasks.complete');
Route::get('/tasks/{id}/edit', [PageController::class, 'edit'])->name('tasks.edit');
Route::put('/tasks/{id}', [PageController::class, 'update'])->name('tasks.update');