<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\Question;
use Illuminate\Support\Facades\Auth;

class AdminExamController extends Controller
{
    public function index()
    {
        $exams = Exam::where('created_by', Auth::id())->withCount('questions')->get();
        return view('admin.exams.index', compact('exams'));
    }

    public function create()
    {
        return view('admin.exams.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date|after:start_time',
        ]);

        $exam = Exam::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.exams.index')->with('success', 'Peperiksaan berjaya ditambah!');
    }

    public function addQuestion($examId)
    {
        $exam = Exam::where('created_by', Auth::id())->with('questions')->findOrFail($examId);
        return view('admin.exams.add_question', compact('exam'));
    }

    public function storeQuestion(Request $request, $examId)
    {
        $exam = Exam::where('created_by', Auth::id())->findOrFail($examId);
        
        $validated = $request->validate([
            'question_text' => 'required|string',
            'type' => 'required|in:objektif,subjektif',
            'option_a' => 'required_if:type,objektif|nullable|string',
            'option_b' => 'required_if:type,objektif|nullable|string',
            'option_c' => 'required_if:type,objektif|nullable|string',
            'option_d' => 'required_if:type,objektif|nullable|string',
            'correct_answer' => 'required_if:type,objektif|nullable|string',
        ]);

        Question::create([
            'exam_id' => $examId,
            'question_text' => $validated['question_text'],
            'type' => $validated['type'],
            'option_a' => $validated['option_a'] ?? null,
            'option_b' => $validated['option_b'] ?? null,
            'option_c' => $validated['option_c'] ?? null,
            'option_d' => $validated['option_d'] ?? null,
            'correct_answer' => $validated['correct_answer'] ?? null,
        ]);

        return back()->with('success', 'Soalan berjaya ditambah!');
    }

    public function destroy($id)
    {
        $exam = Exam::where('created_by', Auth::id())->findOrFail($id);
        $exam->delete();

        return redirect()->route('admin.exams.index')->with('success', 'Peperiksaan berjaya dipadam!');
    }
}
