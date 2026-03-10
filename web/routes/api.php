<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\ApiDashboardController;
use App\Http\Controllers\Api\ApiProjectController;
use App\Http\Controllers\Api\ApiCardController;
use App\Http\Controllers\Api\ApiTimeLogController;
use App\Http\Controllers\Api\ApiBoardController;
use App\Http\Controllers\Api\ApiAdminController;
use App\Http\Controllers\Team\NotificationController;

/*
|--------------------------------------------------------------------------
| API Routes untuk Flutter Mobile App
|--------------------------------------------------------------------------
|
| Semua routes di sini otomatis memiliki prefix '/api'
| Tidak memerlukan CSRF token (otomatis disabled untuk API routes)
| Menggunakan session-based authentication (sama dengan web)
|
*/

// PUBLIC API ROUTES (tanpa autentikasi)
Route::prefix('v1')->group(function () {

    // Authentication
    Route::post('/register', [ApiAuthController::class, 'register']);
    Route::post('/login', [ApiAuthController::class, 'login']);

    // Health check
    Route::get('/health', function () {
        return response()->json([
            'status' => 'ok',
            'message' => 'API is running',
            'timestamp' => now()->toIso8601String(),
        ]);
    });
});

// PROTECTED API ROUTES (memerlukan autentikasi)
Route::prefix('v1')->middleware(['auth:sanctum'])->group(function () {

    // Authentication
    Route::post('/logout', [ApiAuthController::class, 'logout']);

    // User Profile & Dashboard
    Route::get('/me', function (Request $request) {
        return response()->json([
            'success' => true,
            'user' => $request->user()->load('projects', 'assignedCards'),
        ]);
    });

    Route::get('/dashboards', [ApiDashboardController::class, 'index']);

    // Projects
    Route::get('/projects', [ApiProjectController::class, 'index']);
    Route::get('/projects/{project}', [ApiProjectController::class, 'show']);
    Route::post('/projects', [ApiProjectController::class, 'store'])->middleware('role:admin,team_lead');
    Route::put('/projects/{project}', [ApiProjectController::class, 'update'])->middleware('role:admin,team_lead');
    Route::delete('/projects/{project}', [ApiProjectController::class, 'destroy'])->middleware('role:admin');

    // Project Comments & Attachments
    Route::get('/projects/{project}/comments', [ApiProjectController::class, 'getComments']);
    Route::post('/projects/{project}/comments', [ApiProjectController::class, 'addComment']);
    Route::get('/projects/{project}/attachments', [ApiProjectController::class, 'getAttachments']);
    Route::post('/projects/{project}/attachments', [ApiProjectController::class, 'addAttachment']);
    Route::post('/projects/{project}/complete', [ApiProjectController::class, 'markProjectAsComplete']);

    // Boards
    Route::get('/boards', [ApiBoardController::class, 'index']);
    Route::get('/boards/{board}', [ApiBoardController::class, 'show']);
    Route::post('/boards', [ApiBoardController::class, 'store'])->middleware('role:admin,team_lead');
    Route::put('/boards/{board}', [ApiBoardController::class, 'update'])->middleware('role:admin,team_lead');
    Route::delete('/boards/{board}', [ApiBoardController::class, 'destroy'])->middleware('role:admin,team_lead');

    // Cards
    Route::get('/cards', [ApiCardController::class, 'index']);
    Route::get('/cards/{card}', [ApiCardController::class, 'show']);
    Route::post('/cards', [ApiCardController::class, 'store'])->middleware('role:admin,team_lead');
    Route::put('/cards/{card}', [ApiCardController::class, 'update']);
    Route::delete('/cards/{card}', [ApiCardController::class, 'destroy'])->middleware('role:admin,team_lead');

    // Card Actions
    Route::post('/cards/{card}/assign', [ApiCardController::class, 'assign'])->middleware('role:admin,team_lead');
    Route::post('/cards/{card}/move', [ApiCardController::class, 'move']);
    Route::post('/cards/{card}/start', [ApiCardController::class, 'start']);
    Route::post('/cards/{card}/stop', [ApiCardController::class, 'stop']);
    Route::post('/cards/{card}/review', [ApiCardController::class, 'submitForReview']);

    // Card Comments
    Route::get('/cards/{card}/comments', [ApiCardController::class, 'getComments']);
    Route::post('/cards/{card}/comments', [ApiCardController::class, 'addComment']);
    Route::delete('/comments/{comment}', [ApiCardController::class, 'deleteComment']);

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('/notifications/{notification}/mark-as-read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy']);

    // Time Logs
    Route::get('/time-logs/my-logs', [ApiTimeLogController::class, 'myLogs']);
    Route::post('/time-logs/start', [ApiTimeLogController::class, 'start']);
    Route::put('/time-logs/{timeLog}/stop', [ApiTimeLogController::class, 'stop']);

    // Admin Routes
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        Route::get('/users', [ApiAdminController::class, 'getUsers']);
        Route::get('/stats', [ApiAdminController::class, 'getStats']);
        Route::get('/reports', [ApiAdminController::class, 'reports']);
    });

    // Team Lead Routes
    Route::middleware(['role:team_lead,admin'])->prefix('team-lead')->group(function () {
        Route::get('/team', function (Request $request) {
            $teamMembers = \App\Models\User::whereHas('projects', function ($query) use ($request) {
                $query->whereIn('projects.id', $request->user()->projects->pluck('id'));
            })->get();

            return response()->json([
                'success' => true,
                'team_members' => $teamMembers,
            ]);
        });
    });
});
