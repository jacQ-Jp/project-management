<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Show profile page
     */
    public function show()
    {
        $user = Auth::user();
        
        // Get user statistics
        $stats = [
            'total_projects' => $user->projects()->count(),
            'assigned_tasks' => $user->assignedCards()->count(),
            'completed_tasks' => $user->assignedCards()
                ->wherePivot('status', 'done')
                ->count(),
            'active_tasks' => $user->assignedCards()
                ->whereIn('card_assignments.status', ['todo', 'in_progress'])
                ->count(),
        ];

        // Get recent activities
        $recentActivities = \App\Models\HistoryLog::where('user_id', $user->user_id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('profile.show', compact('user', 'stats', 'recentActivities'));
    }

    /**
     * Show edit profile form
     */
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Update profile information
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'full_name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email,' . $user->user_id . ',user_id',
            'username' => 'required|string|max:50|unique:users,username,' . $user->user_id . ',user_id',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                // Delete old avatar if exists
                if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }

                // Store new avatar
                $avatarPath = $request->file('avatar')->store('avatars', 'public');
                $validated['avatar'] = $avatarPath;
            }

            $user->update($validated);

            return back()->with('success', 'Profile berhasil diupdate!');
        } catch (\Exception $e) {
            \Log::error('Error updating profile: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Gagal update profile']);
        }
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => 'required',
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.required' => 'Password lama harus diisi',
            'password.required' => 'Password baru harus diisi',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'password.min' => 'Password minimal 8 karakter',
        ]);

        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah']);
        }

        try {
            $user->update([
                'password' => Hash::make($request->password)
            ]);

            return back()->with('success', 'Password berhasil diupdate!');
        } catch (\Exception $e) {
            \Log::error('Error updating password: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Gagal update password']);
        }
    }

    /**
     * Delete avatar
     */
    public function deleteAvatar()
    {
        $user = Auth::user();

        try {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->update(['avatar' => null]);

            return back()->with('success', 'Avatar berhasil dihapus!');
        } catch (\Exception $e) {
            \Log::error('Error deleting avatar: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Gagal hapus avatar']);
        }
    }
}
