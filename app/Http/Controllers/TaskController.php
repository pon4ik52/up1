<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::query();

        if ($request->get('filter') === 'completed') {
            $query->where('status', 'completed');
        } elseif ($request->get('filter') === 'not_completed') {
            $query->where('status', '!=', 'completed');
        }

        if ($request->get('sort') === 'title') {
            $query->orderBy('title');
        } else {
            $query->orderByDesc('created_at');
        }

        return view('tasks.index', [
            'tasks' => $query->get(),
            'filter' => $request->get('filter', 'all'),
            'sort' => $request->get('sort', 'created'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
        ]);

        try {
            $task = Task::create($data + ['status' => 'not_completed']);
            Log::info('Task created', ['task_id' => $task->id]);
        } catch (Throwable $e) {
            Log::error('Task creation failed', ['message' => $e->getMessage()]);
            throw $e;
        }

        return redirect()->route('tasks.index')->with('success', 'Задача добавлена.');
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
        ]);

        try {
            $task->update($data);
            Log::info('Task updated', ['task_id' => $task->id]);
        } catch (Throwable $e) {
            Log::error('Task update failed', ['task_id' => $task->id, 'message' => $e->getMessage()]);
            throw $e;
        }

        return redirect()->route('tasks.index', $request->only('filter', 'sort'))
            ->with('success', 'Задача изменена.');
    }

    public function updateStatus(Request $request, Task $task)
    {
        $data = $request->validate([
            'status' => 'required|in:completed,in_progress,not_completed',
        ]);

        try {
            $task->update($data);
            Log::info('Task status changed', ['task_id' => $task->id, 'status' => $data['status']]);
        } catch (Throwable $e) {
            Log::error('Task status update failed', ['task_id' => $task->id, 'message' => $e->getMessage()]);
            throw $e;
        }

        return redirect()->route('tasks.index', $request->only('filter', 'sort'))
            ->with('success', 'Статус изменён.');
    }

    public function destroy(Task $task)
    {
        try {
            $id = $task->id;
            $task->delete();
            Log::info('Task deleted', ['task_id' => $id]);
        } catch (Throwable $e) {
            Log::error('Task deletion failed', ['task_id' => $task->id, 'message' => $e->getMessage()]);
            throw $e;
        }

        return redirect()->route('tasks.index')->with('success', 'Задача удалена.');
    }
}
