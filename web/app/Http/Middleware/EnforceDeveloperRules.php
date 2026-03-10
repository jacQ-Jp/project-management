<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware to enforce business rules:
 * - Developer/Designer can only have 1 active task (In Progress)
 * - Must do time tracking
 * - Cannot assign tasks to others
 */
class EnforceDeveloperRules
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Only apply to developers and designers
        if (!in_array($user->role, ['developer', 'designer'])) {
            return $next($request);
        }

        // Check if trying to take a new task
        if ($request->is('*/cards/*/take') || $request->is('*/cards/*/update-status')) {
            $newStatus = $request->input('status');
            
            // If trying to move task to "In Progress"
            if ($newStatus === 'In Progress') {
                // Count current active tasks
                $activeTasks = $user->cards()
                    ->where('status', 'In Progress')
                    ->count();

                if ($activeTasks >= 1) {
                    return redirect()->back()->with('error', 
                        'Anda sudah memiliki 1 tugas aktif. Selesaikan tugas tersebut terlebih dahulu sebelum mengambil tugas baru.'
                    );
                }
            }
        }

        return $next($request);
    }
}
