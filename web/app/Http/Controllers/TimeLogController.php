<?php

namespace App\Http\Controllers;

use App\Models\TimeLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TimeLogController extends Controller
{
    /**
     * Hapus time log (hanya milik sendiri)
     */
    public function destroy($id)
    {
        $user = Auth::user();
        $timeLog = TimeLog::findOrFail($id);

        // Pastikan hanya bisa hapus log milik sendiri
        if ($timeLog->user_id !== $user->user_id) {
            return back()->withErrors(['error' => 'Anda tidak bisa menghapus log orang lain']);
        }

        $timeLog->delete();
        return back()->with('success', 'Time log berhasil dihapus');
    }

    /**
     * Edit time log
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $timeLog = TimeLog::findOrFail($id);

        // Pastikan hanya bisa edit log milik sendiri
        if ($timeLog->user_id !== $user->user_id) {
            return back()->withErrors(['error' => 'Anda tidak bisa edit log orang lain']);
        }

        $validated = $request->validate([
            'duration_minutes' => 'required|integer|min:1',
            'description' => 'nullable|string|max:500',
            'role' => 'nullable|in:developer,designer,tester,reviewer,other'
        ]);

        $timeLog->update($validated);
        return back()->with('success', 'Time log berhasil diupdate');
    }

    /**
     * Bulk delete (hapus berdasarkan filter tanggal)
     */
    public function bulkDelete(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);

        $deleted = TimeLog::where('user_id', $user->user_id)
            ->whereBetween('started_at', [$validated['start_date'], $validated['end_date']])
            ->delete();

        return back()->with('success', "Berhasil menghapus {$deleted} time log");
    }
}
