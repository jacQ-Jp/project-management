<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Project;
use App\Models\TimeLog;

class ApiAdminController extends Controller
{
    public function getUsers()
    {
        $users = User::with('projects')->get();

        return response()->json([
            'success' => true,
            'users' => $users,
        ]);
    }

    public function getStats()
    {
        $stats = [
            'total_users' => User::count(),
            'total_projects' => Project::count(),
            'total_time_logs' => TimeLog::count(),
        ];

        return response()->json([
            'success' => true,
            'stats' => $stats,
        ]);
    }

    public function reports()
    {
        $reports = Project::with('cards', 'users')->get();

        return response()->json([
            'success' => true,
            'reports' => $reports,
        ]);
    }
}
