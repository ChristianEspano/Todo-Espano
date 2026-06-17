<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::orderBy('created_date', 'desc')->get();
        return view('todos.index', compact('todos'));
    }

    public function create()
    {
        return view('todos.create');
    }

    public function edit(Todo $todo)
    {
        return view('todos.edit', compact('todo'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'priority' => 'required|string|in:normal,medium,high',
            'status' => 'required|string|in:pending,completed',
            'due_date' => 'nullable|date',
        ]);

        Todo::create($validated);

        return redirect()->route('todos.index')->with('success', 'To-Do item added successfully!');
    }

    public function update(Request $request, Todo $todo)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'priority' => 'sometimes|required|string|in:normal,medium,high',
            'status' => 'sometimes|required|string|in:pending,completed',
            'due_date' => 'nullable|date',
        ]);

        $todo->update($validated);

        return redirect()->route('todos.index')->with('success', 'To-Do item updated successfully!');
    }

    public function destroy(Todo $todo)
    {
        $todo->delete();

        return redirect()->route('todos.index')->with('success', 'To-Do item deleted successfully!');
    }
}