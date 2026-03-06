<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function tasks()
    {
        $todos = Todo::orderBy('created_at', 'desc')->get();
        return view('tasks', compact('todos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'deadline' => 'nullable|date',
        ]);

        Todo::create([
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'is_completed' => false,
        ]);

        return redirect()->route('tasks')->with('success', 'Tugas baru berhasil ditambahkan!');
    }

    public function complete($id)
    {
        $todo = Todo::findOrFail($id);
        $todo->update(['is_completed' => !$todo->is_completed]);
        return redirect()->back()->with('success', 'Status tugas diperbarui!');
    }

    public function destroy($id)
    {
        $todo = Todo::findOrFail($id);
        $todo->delete();
        return redirect()->back()->with('success', 'Tugas berhasil dihapus!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'deadline' => 'nullable|date',
        ]);

        $todo = Todo::findOrFail($id);
        $todo->update($request->all());

        return redirect()->route('tasks')->with('success', 'Tugas berhasil diperbarui!');
    }
}