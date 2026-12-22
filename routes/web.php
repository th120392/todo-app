<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('tasks.index');
});

// ゴミ箱画面
Route::get('/tasks/trash', [TaskController::class, 'trash'])
    ->name('tasks.trash');

// タスクの復元
Route::patch('/tasks/{task}/restore', [TaskController::class, 'restore'])
    ->name('tasks.restore');

// タスクの完全削除
Route::delete('/tasks/{task}/force-delete', [TaskController::class, 'forceDelete'])
    ->name('tasks.forceDelete');

// タスク完了
Route::patch('/tasks/{task}/complete', [TaskController::class, 'complete'])
    ->name('tasks.complete');

// タスクの基本操作
Route::resource('tasks', TaskController::class)
    ->only(['index', 'store', 'edit', 'update', 'destroy']);