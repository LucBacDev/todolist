<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Auth::user()->todos;
        return view('todos.index', compact('todos'));
    }

    public function create()
    {
        return view('todos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Auth::user()->todos()->create($validated);

        return redirect()->route('todos.index')->with('success', 'Tạo công việc thành công!');
    }

    public function edit(Todo $todo)
    {
        $this->authorize($todo);
        return view('todos.edit', compact('todo'));
    }

    public function update(Request $request, Todo $todo)
    {
        $this->authorize($todo);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $todo->update($validated);

        return redirect()->route('todos.index')->with('success', 'Cập nhật công việc thành công!');
    }

    public function destroy(Todo $todo)
    {
        $this->authorize($todo);
        $todo->delete();
        return redirect()->route('todos.index')->with('success', 'Xóa công việc thành công!');
    }

    public function toggleComplete(Todo $todo)
    {
        $this->authorize($todo);
        $todo->update(['completed' => !$todo->completed]);
        return redirect()->route('todos.index')->with('success', 'Cập nhật trạng thái thành công!');
    }

    private function authorize(Todo $todo)
    {
        if ($todo->user_id !== Auth::user()->id) {
            abort(403, 'Bạn không có quyền truy cập công việc này');
        }
    }
}
