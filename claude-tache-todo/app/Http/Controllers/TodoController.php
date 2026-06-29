<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index(Request $request)
    {
        $filter = in_array($request->get('filter'), ['all', 'active', 'done'])
            ? $request->get('filter')
            : 'all';

        $query = Todo::orderBy('created_at', 'desc');

        if ($filter === 'active') {
            $query->whereIn('status', ['pending', 'in_progress']);
        } elseif ($filter === 'done') {
            $query->completed();
        }

        $todos = $query->get();

        // Single query for all counts — avoids 4 separate COUNT round-trips
        $raw = Todo::selectRaw("
            COUNT(*) as all,
            SUM(CASE WHEN status IN ('pending','in_progress') THEN 1 ELSE 0 END) as active,
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as done
        ")->first();

        $counts = [
            'all'       => (int) $raw->all,
            'active'    => (int) $raw->active,
            'done'      => (int) $raw->done,
            'remaining' => (int) $raw->active,
        ];

        return view('todos.index', compact('todos', 'filter', 'counts'));
    }

    public function store(Request $request)
    {
        Todo::create($request->validate($this->todoRules()));

        return redirect()->route('todos.index')->with('success', 'Task created successfully!');
    }

    public function update(Request $request, Todo $todo)
    {
        $todo->update($request->validate($this->todoRules()));

        return redirect()->route('todos.index')->with('success', 'Task updated successfully!');
    }

    public function toggleStatus(Todo $todo)
    {
        $next = match($todo->status) {
            'pending'     => 'in_progress',
            'in_progress' => 'completed',
            'completed'   => 'pending',
        };

        $todo->update(['status' => $next]);

        return redirect()->back()->with('success', 'Status updated!');
    }

    public function destroy(Todo $todo)
    {
        $todo->delete();

        return redirect()->route('todos.index')->with('success', 'Task deleted!');
    }

    // ── Shared validation rules ───────────────────────────────────────────
    private function todoRules(): array
    {
        return [
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'priority'    => 'required|in:low,medium,high',
            'status'      => 'required|in:pending,in_progress,completed',
            'due_date'    => 'nullable|date',
            'category'    => 'required|in:work,health,personal,study,other',
        ];
    }
}
