<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\User;
use App\Models\ExamSubmission;
use App\Models\StudentAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\Storage;

class AdminExamReviewController extends Controller
{
    /**
     * Display list of students who submitted the exam.
     */
    public function submissions($examId)
    {
        $exam = Exam::where('created_by', Auth::id())->withCount('questions')->findOrFail($examId);

        // Get all submissions for this exam with user details
        $submissions = ExamSubmission::with('user')
            ->where('exam_id', $examId)
            ->orderBy('submitted_at', 'desc')
            ->get()
            ->map(function ($submission) use ($examId) {
                // Count graded answers
                $totalAnswers = StudentAnswer::where('user_id', $submission->user_id)
                    ->where('exam_id', $examId)
                    ->count();

                $gradedAnswers = StudentAnswer::where('user_id', $submission->user_id)
                    ->where('exam_id', $examId)
                    ->whereNotNull('marks')
                    ->count();

                $submission->total_answers = $totalAnswers;
                $submission->graded_answers = $gradedAnswers;
                $submission->is_fully_graded = $totalAnswers === $gradedAnswers;

                return $submission;
            });

        return view('admin.exams.submissions', compact('exam', 'submissions'));
    }

    /**
     * Review individual student's exam answers.
     */
    public function review($examId, $userId)
    {
        $exam = Exam::where('created_by', Auth::id())->with('questions')->findOrFail($examId);
        $user = User::findOrFail($userId);

        // Get submission details
        $submission = ExamSubmission::where('exam_id', $examId)
            ->where('user_id', $userId)
            ->firstOrFail();

        // Get all answers with their questions
        $answers = StudentAnswer::with('question')
            ->where('exam_id', $examId)
            ->where('user_id', $userId)
            ->get()
            ->keyBy('question_id');

        // Organize questions by type
        $objectiveQuestions = $exam->questions->where('type', 'objektif');
        $subjectiveQuestions = $exam->questions->where('type', 'subjektif');

        return view('admin.exams.review', compact(
            'exam',
            'user',
            'submission',
            'answers',
            'objectiveQuestions',
            'subjectiveQuestions'
        ));
    }

    /**
     * Grade a specific answer (mainly for subjective questions).
     */
    public function gradeAnswer(Request $request, $answerId)
    {
        $validated = $request->validate([
            'marks' => 'required|numeric|min:0',
        ]);

        $answer = StudentAnswer::findOrFail($answerId);
        $answer->marks = $validated['marks'];
        $answer->save();

        // Recalculate total score for the exam submission
        $this->updateTotalScore($answer->user_id, $answer->exam_id);

        return back()->with('success', 'Markah telah dikemaskini!');
    }

    /**
     * Update total score for an exam submission.
     */
    private function updateTotalScore($userId, $examId)
    {
        $totalScore = StudentAnswer::where('user_id', $userId)
            ->where('exam_id', $examId)
            ->whereNotNull('marks')
            ->sum('marks');

        // Check if all answers are graded
        $totalAnswers = StudentAnswer::where('user_id', $userId)
            ->where('exam_id', $examId)
            ->count();

        $gradedAnswers = StudentAnswer::where('user_id', $userId)
            ->where('exam_id', $examId)
            ->whereNotNull('marks')
            ->count();

        $isFullyGraded = $totalAnswers === $gradedAnswers;

        ExamSubmission::where('user_id', $userId)
            ->where('exam_id', $examId)
            ->update([
                'total_score' => $totalScore,
                'is_fully_graded' => $isFullyGraded,
            ]);
    }

    /**
     * Release marks to a specific student.
     */
    public function releaseMarks($examId, $userId)
    {
        $submission = ExamSubmission::where('exam_id', $examId)
            ->where('user_id', $userId)
            ->firstOrFail();

        // Check if all answers are graded
        $totalAnswers = StudentAnswer::where('user_id', $userId)
            ->where('exam_id', $examId)
            ->count();

        $gradedAnswers = StudentAnswer::where('user_id', $userId)
            ->where('exam_id', $examId)
            ->whereNotNull('marks')
            ->count();

        if ($totalAnswers !== $gradedAnswers) {
            return back()->with('error', 'Semua soalan mesti dinilai sebelum markah boleh dikeluarkan.');
        }

        $submission->is_released = true;
        $submission->released_at = Carbon::now();
        $submission->save();

        return back()->with('success', 'Markah telah dikeluarkan kepada pelajar!');
    }

    /**
     * Release marks to all fully graded students.
     */
    public function releaseAllMarks($examId)
    {
        $exam = Exam::where('created_by', Auth::id())->findOrFail($examId);

        $submissions = ExamSubmission::where('exam_id', $examId)
            ->where('is_released', false)
            ->get();

        $releasedCount = 0;

        foreach ($submissions as $submission) {
            // Check if all answers are graded
            $totalAnswers = StudentAnswer::where('user_id', $submission->user_id)
                ->where('exam_id', $examId)
                ->count();

            $gradedAnswers = StudentAnswer::where('user_id', $submission->user_id)
                ->where('exam_id', $examId)
                ->whereNotNull('marks')
                ->count();

            if ($totalAnswers === $gradedAnswers) {
                $submission->is_released = true;
                $submission->released_at = Carbon::now();
                $submission->save();
                $releasedCount++;
            }
        }

        return back()->with('success', "Markah telah dikeluarkan kepada {$releasedCount} pelajar!");
    }

    /**
     * Download all student marks for an exam as PDF.
     */
    public function downloadMarksPdf($examId)
    {
        $exam = Exam::where('created_by', Auth::id())->findOrFail($examId);

        $submissions = ExamSubmission::with('user')
            ->where('exam_id', $examId)
            ->orderBy('user_id')
            ->get();

        $html = view('admin.exams.marks_pdf', compact('exam', 'submissions'))->render();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $fileName = 'marks_exam_' . $exam->id . '_' . now()->format('Ymd_His') . '.pdf';

        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
    }
}
