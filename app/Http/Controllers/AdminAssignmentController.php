<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;

class AdminAssignmentController extends Controller
{
    public function index()
    {
        // Paparkan hanya tugasan yang dibuat oleh admin yang login
        $assignments = Assignment::where('created_by', Auth::id())
            ->with('media')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('admin.assignments', compact('assignments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,jpg,jpeg,png,zip|max:10240', // Max 10MB per file
        ]);

        $assignment = Assignment::create([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'created_by' => Auth::id(),
        ]);

        // Handle file uploads
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $assignment->addMedia($file)
                    ->toMediaCollection('attachments');
            }
        }

        return back()->with('success', 'Tugasan berjaya ditambah!');
    }

    public function submissions($id)
    {
        $assignment = Assignment::where('created_by', Auth::id())->findOrFail($id);
        $submissions = Submission::where('assignment_id', $id)
                    ->with('user')
                    ->get();

        return view('admin.submissions', compact('assignment', 'submissions'));
    }

    public function mark(Request $request, $id)
{
    $request->validate([
        'marks' => 'nullable|integer|min:0|max:100',
        'status' => 'required|string',
    ]);

    $submission = \App\Models\Submission::findOrFail($id);
    $submission->update([
        'marks' => $request->marks,
        'status' => $request->status,
    ]);

    return back()->with('success', 'Markah berjaya dikemaskini!');
}

    public function edit($id)
    {
        $assignment = Assignment::where('created_by', Auth::id())->with('media')->findOrFail($id);
        $assignments = Assignment::where('created_by', Auth::id())->with('media')->orderBy('created_at', 'desc')->get();
        return view('admin.assignments', compact('assignment', 'assignments'));
    }

    public function update(Request $request, $id)
    {
        $assignment = Assignment::where('created_by', Auth::id())->findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,jpg,jpeg,png,zip|max:10240',
        ]);

        $assignment->update([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
        ]);

        // Handle new file uploads
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $assignment->addMedia($file)
                    ->toMediaCollection('attachments');
            }
        }

        return redirect()->route('admin.assignments')->with('success', 'Tugasan berjaya dikemaskini!');
    }

    public function destroy($id)
    {
        $assignment = Assignment::where('created_by', Auth::id())->findOrFail($id);

        // Delete associated media files
        $assignment->clearMediaCollection('attachments');

        // Delete the assignment (this will also cascade delete submissions if set in database)
        $assignment->delete();

        return back()->with('success', 'Tugasan berjaya dipadam!');
    }

    // View media file inline (for preview)
    public function viewMedia($mediaId)
    {
        $media = \Spatie\MediaLibrary\MediaCollections\Models\Media::findOrFail($mediaId);
        $model = $media->model;

        // Ensure media belongs to an Assignment
        if (!($model instanceof Assignment)) {
            abort(403);
        }

        // Check if admin owns this assignment OR if user is a student (can view assignments)
        $userRole = Auth::user()->role ?? null;
        if ($model->created_by !== Auth::id() && $userRole !== 'student') {
            abort(403, 'Anda tidak dibenarkan mengakses fail ini.');
        }

        $filePath = $media->getPath();

        // Check if file exists
        if (!\File::exists($filePath)) {
            abort(404, 'Fail tidak dijumpai.');
        }

        // Get file extension
        $ext = strtolower(pathinfo($media->file_name, PATHINFO_EXTENSION));
        
        // For Office documents, convert to download so user can open with their app
        // This is expected behavior - browsers can't view .docx/.xlsx/.pptx
        $officeExts = ['docx', 'xlsx', 'pptx', 'doc', 'xls', 'ppt'];
        if (in_array($ext, $officeExts)) {
            // Return as download instead
            return response()->download($filePath, $media->file_name);
        }

        // For PDFs and images, display inline
        return response()->file($filePath, [
            'Content-Type' => $media->mime_type,
            'Content-Disposition' => 'inline; filename="' . $media->file_name . '"'
        ]);
    }

    // Download media file
    public function downloadMedia($mediaId)
    {
        $media = \Spatie\MediaLibrary\MediaCollections\Models\Media::findOrFail($mediaId);
        $model = $media->model;

        // Ensure media belongs to an Assignment
        if (!($model instanceof Assignment)) {
            abort(403);
        }

        // Check if admin owns this assignment OR if user is a student (can view assignments)
        $userRole = Auth::user()->role ?? null;
        if ($model->created_by !== Auth::id() && $userRole !== 'student') {
            abort(403, 'Anda tidak dibenarkan mengakses fail ini.');
        }

        $filePath = $media->getPath();

        // Check if file exists
        if (!\File::exists($filePath)) {
            abort(404, 'Fail tidak dijumpai.');
        }

        return response()->download($filePath, $media->file_name);
    }
}

