<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\User;

class ProjectController extends Controller
{
    public function index()
    {
        return Project::with('creator')->get();
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if (!in_array($user->role, ['Admin', 'HR', 'Manager'])) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'deadline' => 'nullable|date',
            'assignees' => 'nullable|array',
            'assignees.*' => 'exists:users,id',
        ]);

        $project = Project::create(array_merge($validated, [
            'created_by' => $user->id,
            'status' => 'in-progress'
        ]));

        $user->points += 20;
        $user->save();

        return response()->json($project, 201);
    }

    public function show($id)
    {
        return Project::with('creator')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        $user = $request->user();

        if ($project->created_by !== $user->id && !in_array($user->role, ['Admin', 'HR'])) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'string',
            'description' => 'nullable|string',
            'deadline' => 'nullable|date',
            'assignees' => 'nullable|array',
            'assignees.*' => 'exists:users,id',
            'status' => 'nullable|in:pending,in-progress,completed',
        ]);

        $project->update($validated);

        return $project;
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $user = request()->user();

        if ($project->created_by !== $user->id && !in_array($user->role, ['Admin', 'HR'])) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $project->delete();
        return response()->json(null, 204);
    }

    public function complete($id)
    {
        $project = Project::findOrFail($id);
        $user = request()->user();

        $assignees = $project->assignees ?? [];
        if (!in_array($user->id, $assignees) || $project->status !== 'in-progress') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $project->status = 'completed';
        $project->save();

        foreach ($assignees as $assigneeId) {
            $assignee = User::find($assigneeId);
            if ($assignee) {
                $assignee->points += 30;
                $assignee->save();
            }
        }

        return $project;
    }
}