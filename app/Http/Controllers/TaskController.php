<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;

class TaskController extends Controller {
    public function index() {
        return Task::with(['creator', 'assignee', 'project'])->get();
    }

    public function store(Request $request) {
        $user = $request->user();
        if (!in_array($user->role, ['Admin', 'HR', 'Manager'])) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string',
            'project_id' => 'nullable|exists:projects,id',
            'assignee_id' => 'nullable|exists:users,id',
            'deadline' => 'nullable|date',
        ]);

        $task = Task::create(array_merge($validated, ['created_by' => $user->id, 'status' => 'pending']));

        $user->points += 10;
        $user->save();

        return response()->json($task, 201);
    }

    public function show($id) {
        return Task::with(['creator', 'assignee', 'project'])->findOrFail($id);
    }

    public function update(Request $request, $id) {
        $task = Task::findOrFail($id);
        $user = $request->user();

        if ($task->created_by !== $user->id && !in_array($user->role, ['Admin', 'HR'])) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'string',
            'project_id' => 'nullable|exists:projects,id',
            'assignee_id' => 'nullable|exists:users,id',
            'deadline' => 'nullable|date',
            'status' => 'nullable|in:pending,in-progress,completed',
        ]);

        $task->update($validated);

        return $task;
    }

    public function destroy($id) {
        $task = Task::findOrFail($id);
        $user = request()->user();

        if ($task->created_by !== $user->id && !in_array($user->role, ['Admin', 'HR'])) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $task->delete();
        return response()->json(null, 204);
    }

    public function complete($id) {
        $task = Task::findOrFail($id);
        $user = request()->user();

        if ($task->assignee_id !== $user->id || $task->status !== 'in-progress') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $task->status = 'completed';
        $task->save();

        $user->points += 15;
        $user->save();

        return $task;
    }
}