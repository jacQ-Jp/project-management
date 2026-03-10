<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminProjectController;
use App\Http\Controllers\Admin\AdminTeamController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Lead\LeadProjectController;
use App\Http\Controllers\Team\DashboardController;
use App\Http\Controllers\Project\ProjectController;
use App\Http\Controllers\Project\CardController;
use App\Http\Controllers\Project\BoardController;
use App\Http\Controllers\Team\TeamTimeTrackingController;
use App\Http\Controllers\Team\HistoryController;
use App\Http\Controllers\Team\FileController;
use App\Http\Controllers\Team\NotificationController;
use App\Http\Controllers\Lead\LeadSubmissionController;
use App\Http\Controllers\Lead\LeadCardController;
use App\Http\Controllers\Member\MemberCardController;
use App\Http\Controllers\Project\SubtaskController;
use App\Http\Controllers\Team\ManagementReportController;

// ------------------------------------------------------
// 🏠 LANDING PAGE
// ------------------------------------------------------
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboards');
    }
    return redirect()->route('landing');
})->name('home');

Route::get('/landing', function () {
    if (auth()->check()) {
        return redirect()->route('dashboards');
    }
    return view('landing');
})->name('landing');

// ------------------------------------------------------
// 🔐 AUTHENTICATION ROUTES
// ------------------------------------------------------
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
});

// ------------------------------------------------------
// 🛡️ PROTECTED ROUTES
// ------------------------------------------------------
Route::middleware(['auth'])->group(function () {

    // 🔸 Redirect ke dashboard sesuai role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 🔹 Dashboard umum (lead, member)
    Route::get('/dashboards', [DashboardController::class, 'index'])->name('dashboards');
    Route::get('/dashboards/lead', [DashboardController::class, 'lead'])->name('dashboards.lead');
    Route::get('/dashboards/member', [DashboardController::class, 'member'])->name('dashboards.member');
    Route::get('/dashboards/developer', [DashboardController::class, 'developer'])->name('dashboards.developer');
    Route::get('/dashboards/designer', [DashboardController::class, 'designer'])->name('dashboards.designer');

    // 📊 REPORTS (untuk semua user)
    Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [\App\Http\Controllers\ReportController::class, 'export'])->name('reports.export');

    // 👤 PROFILE (untuk semua user)
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    Route::delete('/profile/avatar', [\App\Http\Controllers\ProfileController::class, 'deleteAvatar'])->name('profile.deleteAvatar');

    // 📅 KALENDER & DEADLINE
    Route::get('/calendar', [\App\Http\Controllers\CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/calendar/{card}/details', [\App\Http\Controllers\CalendarController::class, 'getCardDetails'])->name('calendar.details');
    Route::post('/calendar/comment', [\App\Http\Controllers\CalendarController::class, 'addComment'])->name('calendar.comment');

    // ⏱️ TIME LOG MANAGEMENT (hapus/edit history)
    Route::delete('/timelogs/{id}', [\App\Http\Controllers\TimeLogController::class, 'destroy'])->name('timelogs.destroy');
    Route::put('/timelogs/{id}', [\App\Http\Controllers\TimeLogController::class, 'update'])->name('timelogs.update');
    Route::post('/timelogs/bulk-delete', [\App\Http\Controllers\TimeLogController::class, 'bulkDelete'])->name('timelogs.bulkDelete');

    // 📝 SUBMISSIONS (Developer/Designer: Tugas Selesai)
    Route::get('/submissions/completed', [\App\Http\Controllers\SubmissionController::class, 'completed'])->name('submissions.completed');

    // --------------------------------------------------
    // 👑 ADMIN ROUTES
    // --------------------------------------------------
    Route::middleware(['role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
            Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
            Route::get('/project-reports', [ManagementReportController::class, 'index'])->name('project-reports');
            Route::get('/members/availability', [AdminController::class, 'memberAvailability'])->name('members.availability');

            // Users Management (Admin can create and delete users)
            Route::resource('users', AdminUserController::class)->only(['index', 'show', 'create', 'store', 'destroy']);

            Route::get('/settings', [AdminController::class, 'settings'])->name('settings');

            // Projects Management (Admin - CRUD Project + Pilih Lead + Manage Members)
            Route::resource('projects', AdminProjectController::class);
            Route::post('projects/{project}/add-members', [AdminProjectController::class, 'addMembers'])->name('projects.add-members');
            Route::delete('projects/{project}/members/{user}', [AdminProjectController::class, 'removeMember'])->name('projects.remove-member');
            
            // Admin Monitoring - Read-Only Boards (View Only, No Card Detail)
            Route::get('projects/{project}/boards', [AdminProjectController::class, 'viewBoards'])->name('projects.boards');
        });

    // --------------------------------------------------
    // 👥 TEAM LEAD ROUTES
    // --------------------------------------------------
    // ✅ Lead general routes (list projects / submissions)
    Route::middleware(['auth', 'role:lead'])->prefix('lead')->name('lead.')->group(function () {
        Route::resource('projects', LeadProjectController::class)->except(['create','store','destroy']);
        Route::get('projects/{project}/boards', [LeadProjectController::class,'boards'])->name('projects.boards');
        Route::get('submissions', [LeadSubmissionController::class,'index'])->name('submissions.index');
        Route::get('submissions/{card}', [LeadSubmissionController::class,'show'])->name('submissions.show');
    });

    // ✅ Lead project-specific routes (add/remove member, approve/reject)
    Route::middleware(['auth','role:lead'])->prefix('lead')->name('lead.')->group(function() {
        Route::post('projects/{project}/add-member',[LeadProjectController::class,'addMember'])->name('projects.add-member');
        Route::put('projects/{project}/members/{user}/update-role', 
            [LeadProjectController::class,'updateMemberRole']
        )->name('projects.update-member-role');
        Route::delete('projects/{project}/remove-member/{user}',[LeadProjectController::class,'removeMember'])->name('projects.remove-member');
        Route::patch('submissions/{card}/accept',[LeadSubmissionController::class,'accept'])->name('submissions.accept');
        Route::patch('submissions/{card}/reject',[LeadSubmissionController::class,'reject'])->name('submissions.reject');
        Route::patch('submissions/{card}/approve',[LeadSubmissionController::class,'approve'])->name('submissions.approve');
        
        // Card review route
        Route::post('cards/{card}/review', [CardController::class, 'reviewCard'])->name('cards.review');
    });

    // --------------------------------------------------
    // 👨‍💻 TEAM MEMBER ROUTES (Developer, Designer, etc)
    // --------------------------------------------------
    Route::middleware(['role:member,developer,designer'])
        ->prefix('member')
        ->name('member.')
        ->group(function () {
            Route::get('projects', [MemberCardController::class, 'myProjects'])->name('projects');
            Route::get('cards', [MemberCardController::class, 'index'])->name('cards.index');
            Route::get('cards/{card}', [MemberCardController::class, 'show'])->name('cards.show');
            Route::patch('cards/{card}/status', [MemberCardController::class, 'updateStatus'])->name('cards.updateStatus');
            Route::post('cards/{card}/upload', [MemberCardController::class, 'uploadAttachment'])->name('cards.uploadAttachment');
            Route::post('cards/{card}/comment', [MemberCardController::class, 'addComment'])->name('cards.addComment');
            
            // Subtask routes
            Route::post('cards/{card}/subtasks', [MemberCardController::class, 'storeSubtask'])->name('cards.subtasks.store');
            Route::patch('cards/{card}/subtasks/{subtask}/status', [MemberCardController::class, 'updateSubtaskStatus'])->name('cards.subtasks.update-status');
            Route::delete('cards/{card}/subtasks/{subtask}', [MemberCardController::class, 'destroySubtask'])->name('cards.subtasks.destroy');
            
            // Timer & Submission routes
            Route::post('cards/{card}/start-timer', [MemberCardController::class, 'startTimer'])->name('cards.startTimer');
            Route::post('cards/{card}/pause-timer', [MemberCardController::class, 'pauseTimer'])->name('cards.pauseTimer');
            Route::post('cards/{card}/resume-timer', [MemberCardController::class, 'resumeTimer'])->name('cards.resumeTimer');
            Route::post('cards/{card}/stop-timer', [MemberCardController::class, 'stopTimer'])->name('cards.stopTimer');
            Route::post('cards/{card}/submit-review', [MemberCardController::class, 'submitForReview'])->name('cards.submitForReview');
            Route::post('cards/{card}/update-status', [CardController::class, 'updateStatus'])->name('cards.update-status');
            Route::post('cards/{card}/submit', [CardController::class, 'submitCard'])->name('cards.submit');
            Route::post('cards/{card}/upload-attachment', [CardController::class, 'uploadAttachment'])->name('cards.upload-attachment');
        });

    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');

    // 🚀 PROJECT & TEAM SHARED ROUTES
    // --------------------------------------------------
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

    Route::prefix('projects/{project}')->name('projects.')->group(function () {
        Route::get('kanban', [BoardController::class, 'showProjectBoard'])->name('kanban');
        Route::post('boards', [BoardController::class, 'store'])->name('boards.store');
        Route::put('boards/{board}', [BoardController::class, 'update'])->name('boards.update');
        Route::delete('boards/{board}', [BoardController::class, 'destroy'])->name('boards.destroy');
        
        Route::prefix('cards')->name('cards.')->group(function () {
            Route::post('/', [CardController::class, 'store'])->name('store');
            Route::put('/{card}', [CardController::class, 'update'])->name('update');
            Route::delete('/{card}', [CardController::class, 'destroy'])->name('destroy');
            Route::post('/{card}/assign', [CardController::class, 'assign'])->name('assign');
            Route::post('/{card}/unassign', [CardController::class, 'unassign'])->name('unassign');
            Route::post('/{card}/move', [CardController::class, 'move'])->name('move');
            Route::post('/{card}/comments', [CardController::class, 'storeComment'])->name('comments.store');
            
            // Subtasks
            Route::post('/{card}/subtasks', [SubtaskController::class, 'store'])->name('subtasks.store');
            Route::put('/{card}/subtasks/{subtask}', [SubtaskController::class, 'update'])->name('subtasks.update');
            Route::delete('/{card}/subtasks/{subtask}', [SubtaskController::class, 'destroy'])->name('subtasks.destroy');
        });
    });

    Route::prefix('team')->name('team.')->middleware('auth')->group(function () {
        Route::get('time-tracking', [TeamTimeTrackingController::class, 'index'])->name('time-tracking.index');
    });

    Route::get('/files/{file}/download', [App\Http\Controllers\Team\FileController::class, 'download'])
    ->name('files.download');

    Route::middleware('auth')->group(function () {
        Route::get('history', [HistoryController::class, 'index'])->name('history.index');
        Route::get('/history/{id}', [HistoryController::class, 'show'])->name('history.show');
        Route::delete('history/clear', [HistoryController::class, 'clear'])->name('history.clear');
        
        // Notifications
        Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('notifications/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
        Route::post('notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
        
        // Profile routes
        Route::get('profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
        Route::get('profile/edit', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
        Route::put('profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    });
});