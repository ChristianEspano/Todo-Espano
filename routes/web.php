<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('todos/create', [TodoController::class, 'create'])
    ->name('todos.create');

Route::get('todos/{todo}/edit', [TodoController::class, 'edit'])
    ->name('todos.edit');

Route::resource('todos', TodoController::class)
    ->except(['create', 'edit', 'show']);

Route::redirect('/', '/todos');