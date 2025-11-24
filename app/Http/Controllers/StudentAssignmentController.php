<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class StudentAssignmentController extends Controller
{
    public function index()
    {
        $assignments = Assignment::with(['submissions' => function ($query) {
            $query->where('user_id', Auth::id());
        }, 'media'])->orderBy('created_at', 'desc')->get();

        return view('student.assignment', compact('assignments'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,docx,zip|max:5120',
        ]);

        try {
            $path = $request->file('file')->store('submissions', 'public');

            Submission::create([
                'assignment_id' => $id,
                'user_id' => Auth::id(),
                'file_path' => $path,
                'status' => 'Menunggu Semakan',
            ]);

            return back()->with('toast', [
                'type' => 'success',
                'title' => 'Berjaya!',
                'text' => 'Tugasan berjaya dihantar.'
            ]);
        } catch (\Exception $e) {
            Log::error('Submission upload error: ' . $e->getMessage());

            return back()->with('toast', [
                'type' => 'error',
                'title' => 'Ralat!',
                'text' => 'Tugasan gagal dihantar. Sila cuba lagi.'
            ])->withInput();
        }
    }

    public function download($id)
    {
        $submission = Submission::findOrFail($id);

        // Ensure the submission belongs to the authenticated user
        if ($submission->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$submission->file_path) {
            abort(404);
        }

        // Check if file exists on the public disk
        if (!\Illuminate\Support\Facades\Storage::disk('public')->exists($submission->file_path)) {
            abort(404);
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->download(
            $submission->file_path,
            $submission->file_name ?? basename($submission->file_path)
        );
    }
}


