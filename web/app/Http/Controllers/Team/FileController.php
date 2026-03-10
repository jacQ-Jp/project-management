<?php

namespace App\Http\Controllers\Team;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class FileController extends Controller
{
    /**
     * Upload file to a card
     */
    public function upload(Request $request, Card $card)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // Max 10MB
        ]);

        // Check if user has access to this card
        $user = Auth::user();
        $hasAccess = $card->assignees()->where('users.user_id', $user->user_id)->exists();
        
        if (!$hasAccess && $user->role !== 'admin' && $user->role !== 'lead') {
            return back()->with('error', 'You do not have permission to upload files to this card.');
        }

        // Store the file
        $uploadedFile = $request->file('file');
        $filename = time() . '_' . $uploadedFile->getClientOriginalName();
        $path = $uploadedFile->storeAs('card-files', $filename, 'public');

        // Create file record
        File::create([
            'card_id' => $card->id,
            'file_name' => $filename,
            'file_path' => $path,
            'uploaded_by' => $user->user_id,
        ]);

        return back()->with('success', 'File uploaded successfully!');
    }

    /**
     * Download a file
     */
    public function download(File $file)
    {
        $user = Auth::user();
        
        // Check if user has access to this card
        $card = $file->card;

        if (!$card) {
            return back()->with('error', 'This file is not linked to any card.');
        }

        // Check access: admin, assignee, or lead who is member of the project
        $isAssignee = $card->assignees()->where('users.user_id', $user->user_id)->exists();
        
        $isLeadOfProject = false;
        if ($user->role === 'lead') {
            $isLeadOfProject = DB::table('project_members')
                ->where('project_id', $card->project_id)
                ->where('user_id', $user->user_id)
                ->where('role', 'lead')
                ->exists();
        }
                
        if (!$isAssignee && !$isLeadOfProject && $user->role !== 'admin') {
            abort(403, 'You do not have permission to download this file.');
        }

        $filePath = storage_path('app/public/' . $file->path);
        
        if (!file_exists($filePath)) {
            return back()->with('error', 'File not found.');
        }

        return response()->download($filePath, $file->file_name);
    }

    /**
     * Delete a file
     */
    public function destroy(File $file)
    {
        $user = Auth::user();
        
        // Only admin, lead, or the uploader can delete
        if ($user->role !== 'admin' && $user->role !== 'lead') {
            return back()->with('error', 'You do not have permission to delete this file.');
        }

        // Delete file from storage
        if (Storage::disk('public')->exists($file->path)) {
            Storage::disk('public')->delete($file->path);
        }

        // Delete file record
        $file->delete();

        return back()->with('success', 'File deleted successfully!');
    }
}
