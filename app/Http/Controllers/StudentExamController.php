<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamSubmission;
use App\Models\StudentAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StudentExamController extends Controller
{
    /**
     * Display a listing of available exams.
     */
    public function index()
    {
        $now = Carbon::now();

        // Get all exams with their questions count
        $exams = Exam::withCount('questions')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($exam) use ($now) {
                // Determine exam status
                $exam->status = $this->getExamStatus($exam, $now);
                $exam->can_start = $exam->status === 'active';
                return $exam;
            });

        return view('student.exam.index', compact('exams'));
    }

    /**
     * Show the exam details and questions.
     */
    public function show(Exam $exam)
    {
        $exam->load(['questions']);
        $now = Carbon::now();

        $status = $this->getExamStatus($exam, $now);

        // Prevent access if exam is not active
        if ($status !== 'active') {
            return redirect()->route('student.exam.index')
                ->with('error', 'Peperiksaan ini tidak tersedia pada masa ini.');
        }

        // Check if student has already submitted this exam
        $existingSubmission = ExamSubmission::where('user_id', Auth::id())
            ->where('exam_id', $exam->id)
            ->first();

        if ($existingSubmission) {
            return redirect()->route('student.exam.index')
                ->with('error', 'Anda telah menghantar jawapan untuk peperiksaan ini.');
        }

        return view('student.exam.show', compact('exam'));
    }

    /**
     * Submit exam answers.
     */
    public function submit(Request $request, Exam $exam)
    {
        $exam->load(['questions']);
        $now = Carbon::now();

        $status = $this->getExamStatus($exam, $now);

        // Prevent submission if exam is not active
        if ($status !== 'active') {
            return redirect()->route('student.exam.index')
                ->with('error', 'Masa peperiksaan telah tamat.');
        }

        $userId = Auth::id();

        // Check if student has already submitted this exam
        $existingSubmission = ExamSubmission::where('user_id', $userId)
            ->where('exam_id', $exam->id)
            ->first();

        if ($existingSubmission) {
            return redirect()->route('student.exam.index')
                ->with('error', 'Anda telah menghantar jawapan untuk peperiksaan ini.');
        }

        DB::beginTransaction();

        try {
            // Store all student answers
            foreach ($exam->questions as $question) {
                $answerKey = 'question_' . $question->id;

                if ($request->has($answerKey)) {
                    $answerValue = $request->input($answerKey);

                    // Determine if it's objective or subjective
                    if ($question->type === 'objektif') {
                        // Store selected option
                        StudentAnswer::create([
                            'user_id' => $userId,
                            'exam_id' => $exam->id,
                            'question_id' => $question->id,
                            'selected_option' => $answerValue,
                            'answer_text' => null,
                            'marks' => null, // Will be auto-graded or manually graded later
                        ]);
                    } else {
                        // Store subjective answer
                        StudentAnswer::create([
                            'user_id' => $userId,
                            'exam_id' => $exam->id,
                            'question_id' => $question->id,
                            'selected_option' => null,
                            'answer_text' => $answerValue,
                            'marks' => null, // Will be manually graded by admin
                        ]);
                    }
                }
            }

            // Create exam submission record
            ExamSubmission::create([
                'user_id' => $userId,
                'exam_id' => $exam->id,
                'submitted_at' => $now,
                'total_score' => null, // Will be calculated after grading
            ]);

            // Auto-grade objective questions
            $this->autoGradeObjectiveQuestions($userId, $exam->id);

            DB::commit();

            return redirect()->route('student.exam.index')
                ->with('success', 'Jawapan anda telah berjaya dihantar!');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('student.exam.index')
                ->with('error', 'Terdapat ralat semasa menghantar jawapan. Sila cuba lagi.');
        }
    }

    /**
     * Auto-grade objective questions by comparing with correct answers.
     */
    private function autoGradeObjectiveQuestions($userId, $examId)
    {
        $answers = StudentAnswer::where('user_id', $userId)
            ->where('exam_id', $examId)
            ->whereNotNull('selected_option')
            ->with('question')
            ->get();

        foreach ($answers as $answer) {
            if ($answer->question && $answer->question->correct_answer) {
                // Compare student's answer with correct answer
                $isCorrect = strtoupper($answer->selected_option) === strtoupper($answer->question->correct_answer);

                // Assign marks (1 for correct, 0 for incorrect)
                $answer->marks = $isCorrect ? 1 : 0;
                $answer->save();
            }
        }

        // Update is_fully_graded status
        $this->updateGradingStatus($userId, $examId);
    }

    /**
     * Update grading status for exam submission.
     */
    private function updateGradingStatus($userId, $examId)
    {
        $totalAnswers = StudentAnswer::where('user_id', $userId)
            ->where('exam_id', $examId)
            ->count();

        $gradedAnswers = StudentAnswer::where('user_id', $userId)
            ->where('exam_id', $examId)
            ->whereNotNull('marks')
            ->count();

        $totalScore = StudentAnswer::where('user_id', $userId)
            ->where('exam_id', $examId)
            ->whereNotNull('marks')
            ->sum('marks');

        $isFullyGraded = $totalAnswers === $gradedAnswers;

        ExamSubmission::where('user_id', $userId)
            ->where('exam_id', $examId)
            ->update([
                'total_score' => $totalScore,
                'is_fully_graded' => $isFullyGraded,
            ]);
    }

    /**
     * Display student's exam results (only released ones).
     */
    public function results()
    {
        $userId = Auth::id();

        // Get all released exam submissions for this student
        $submissions = ExamSubmission::where('user_id', $userId)
            ->where('is_released', true)
            ->with(['exam'])
            ->orderBy('released_at', 'desc')
            ->get();

        return view('student.exam.results', compact('submissions'));
    }

    /**
     * Show detailed results for a specific exam.
     */
    public function resultDetail(Exam $exam)
    {
        $userId = Auth::id();

        // Get the submission for this exam
        $submission = ExamSubmission::where('user_id', $userId)
            ->where('exam_id', $exam->id)
            ->where('is_released', true)
            ->first();

        // If no released submission found, deny access
        if (!$submission) {
            return redirect()->route('student.exam.results')
                ->with('error', 'Keputusan peperiksaan ini belum dikeluarkan atau tidak dijumpai.');
        }

        // Get all answers with questions
        $answers = StudentAnswer::where('user_id', $userId)
            ->where('exam_id', $exam->id)
            ->with(['question'])
            ->get();

        return view('student.exam.result-detail', compact('exam', 'submission', 'answers'));
    }

    /**
     * Determine exam status based on current time.
     */
    private function getExamStatus($exam, $now)
    {
        // If no time restrictions, exam is always active
        if (!$exam->start_time && !$exam->end_time) {
            return 'active';
        }

        // Check if exam hasn't started yet
        if ($exam->start_time && $now->lt(Carbon::parse($exam->start_time))) {
            return 'upcoming';
        }

        // Check if exam has ended
        if ($exam->end_time && $now->gt(Carbon::parse($exam->end_time))) {
            return 'ended';
        }

        // Exam is currently active
        return 'active';
    }
}
