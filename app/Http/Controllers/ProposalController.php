<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proposal;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;

class ProposalController extends Controller {
    public function index() {
        return Proposal::with(['proposer'])->get();
    }

    public function store(Request $request) {
        $user = $request->user();

        $validated = $request->validate([
            'type' => 'required|in:project,task',
            'title' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $proposal = Proposal::create(array_merge($validated, ['proposed_by' => $user->id]));

        return response()->json($proposal, 201);
    }

    public function show($id) {
        return Proposal::with(['proposer'])->findOrFail($id);
    }

    public function update(Request $request, $id) {
        $proposal = Proposal::findOrFail($id);
        $user = $request->user();

        if ($proposal->proposed_by !== $user->id && !in_array($user->role, ['Admin', 'HR'])) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'type' => 'in:project,task',
            'title' => 'string',
            'description' => 'nullable|string',
            'status' => 'nullable|in:pending,approved,rejected',
        ]);

        $proposal->update($validated);

        return $proposal;
    }

    public function destroy($id) {
        $proposal = Proposal::findOrFail($id);
        $user = request()->user();

        if ($proposal->proposed_by !== $user->id && !in_array($user->role, ['Admin', 'HR'])) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $proposal->delete();
        return response()->json(null, 204);
    }

    public function approve($id) {
        $proposal = Proposal::findOrFail($id);
        $user = request()->user();

        if (!in_array($user->role, ['Admin', 'HR'])) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($proposal->status !== 'pending') {
            return response()->json(['message' => 'Proposal not pending'], 400);
        }

        $proposal->status = 'approved';
        $proposal->save();

        $proposer = User::find($proposal->proposed_by);

        if ($proposal->type === 'project') {
            Project::create([
                'title' => $proposal->title,
                'description' => $proposal->description,
                'assignees' => [],
                'status' => 'in-progress',
                'created_by' => $proposal->proposed_by,
            ]);
            if ($proposer) {
                $proposer->points += 25;
                $proposer->save();
            }
        } else {
            Task::create([
                'title' => $proposal->title,
                'project_id' => null,
                'assignee_id' => null,
                'status' => 'pending',
                'created_by' => $proposal->proposed_by,
            ]);
            if ($proposer) {
                $proposer->points += 15;
                $proposer->save();
            }
        }

        return $proposal;
    }

    public function reject($id) {
        $proposal = Proposal::findOrFail($id);
        $user = request()->user();

        if (!in_array($user->role, ['Admin', 'HR'])) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($proposal->status !== 'pending') {
            return response()->json(['message' => 'Proposal not pending'], 400);
        }

        $proposal->status = 'rejected';
        $proposal->save();

        return $proposal;
    }
}