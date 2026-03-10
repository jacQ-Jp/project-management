<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckRoleMiddleware
{
    public function handle($request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            abort(403, 'Unauthorized');
        }

        $user = Auth::user();

        // roles boleh dipisah dengan koma
        $acceptedRoles = is_array($roles[0]) ? $roles[0] : explode(',', $roles[0]);

        // --- CASE 1: role di users table ---
        if (in_array($user->role, $acceptedRoles)) {
            return $next($request);
        }

        // --- CASE 2: Special handling for lead role ---
        // Lead role can be checked from project_members table even for general routes
        if (in_array('lead', $acceptedRoles)) {
            $isLeadInAnyProject = DB::table('project_members')
                ->where('user_id', $user->user_id)
                ->where('role', 'lead')
                ->exists();
            
            if ($isLeadInAnyProject) {
                return $next($request);
            }
        }

        // --- CASE 3: role di project_members table (developer, designer) ---
        if (in_array('developer', $acceptedRoles) || in_array('designer', $acceptedRoles)) {

            $projectId = $request->route('project')
                ?? $request->project_id
                ?? $request->input('project_id');

            if ($projectId) {
                $hasProjectRole = DB::table('project_members')
                    ->where('user_id', $user->user_id)
                    ->where('project_id', $projectId)
                    ->whereIn('role', $acceptedRoles)
                    ->exists();

                if ($hasProjectRole) {
                    return $next($request);
                }
            }
        }

        abort(403, 'Unauthorized access.');
    }
}