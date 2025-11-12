<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;
use App\Models\Proposal;

class DashboardController extends Controller {
    public function index(Request $request) {
        $user = $request->user();

        $data = [
            'total_projects' => Project::count(),
            'total_tasks' => Task::count(),
            'pending_proposals' => Proposal::where('status', 'pending')->count(),
            'your_points' => $user->points,
        ];

        return response()->json($data);
    }
}