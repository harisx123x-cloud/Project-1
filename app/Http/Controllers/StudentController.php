<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamSubmission;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\StudentAnswer;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class StudentController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $now = Carbon::now();

        // Exam Statistics
        $totalExams = Exam::count();
        $completedExams = ExamSubmission::where('user_id', $userId)->count();
        $pendingExams = $totalExams - $completedExams;

        // Average exam score
        $averageExamScore = ExamSubmission::where('user_id', $userId)
            ->whereNotNull('total_score')
            ->avg('total_score');

        // Released results count
        $releasedResults = ExamSubmission::where('user_id', $userId)
            ->where('is_released', true)
            ->count();

        // Upcoming exams
        $upcomingExams = Exam::where('start_time', '>', $now)
            ->orWhere(function($query) use ($now) {
                $query->where('start_time', '<=', $now)
                      ->where('end_time', '>=', $now);
            })
            ->withCount('questions')
            ->orderBy('start_time')
            ->take(5)
            ->get()
            ->map(function ($exam) use ($userId, $now) {
                $exam->status = $this->getExamStatus($exam, $now);
                $exam->hasSubmitted = ExamSubmission::where('exam_id', $exam->id)
                    ->where('user_id', $userId)
                    ->exists();
                return $exam;
            });

        // Recent exam results
        $recentResults = ExamSubmission::where('user_id', $userId)
            ->where('is_released', true)
            ->with('exam')
            ->orderBy('released_at', 'desc')
            ->take(5)
            ->get();

        // Assignment Statistics
        $totalAssignments = Assignment::count();
        $completedAssignments = Submission::where('user_id', $userId)->count();
        $pendingAssignments = $totalAssignments - $completedAssignments;

        // Average assignment score
        $averageAssignmentScore = Submission::where('user_id', $userId)
            ->whereNotNull('marks')
            ->avg('marks');

        // Upcoming assignments
        $upcomingAssignments = Assignment::where('due_date', '>=', $now->format('Y-m-d'))
            ->orderBy('due_date')
            ->take(5)
            ->get()
            ->map(function ($assignment) use ($userId) {
                $assignment->hasSubmitted = Submission::where('assignment_id', $assignment->id)
                    ->where('user_id', $userId)
                    ->exists();
                $assignment->submission = Submission::where('assignment_id', $assignment->id)
                    ->where('user_id', $userId)
                    ->first();
                return $assignment;
            });

        // Performance trend (last 5 exams)
        $performanceTrend = ExamSubmission::where('user_id', $userId)
            ->whereNotNull('total_score')
            ->with('exam')
            ->orderBy('submitted_at', 'desc')
            ->take(5)
            ->get()
            ->reverse();

        return view('student.dashboard', compact(
            'totalExams', 'completedExams', 'pendingExams', 'averageExamScore', 'releasedResults',
            'totalAssignments', 'completedAssignments', 'pendingAssignments', 'averageAssignmentScore',
            'upcomingExams', 'recentResults', 'upcomingAssignments', 'performanceTrend'
        ));
    }

    /**
     * Determine exam status based on current time.
     */
    private function getExamStatus($exam, $now)
    {
        if (!$exam->start_time && !$exam->end_time) {
            return 'active';
        }

        if ($exam->start_time && $now->lt(Carbon::parse($exam->start_time))) {
            return 'upcoming';
        }

        if ($exam->end_time && $now->gt(Carbon::parse($exam->end_time))) {
            return 'ended';
        }

        return 'active';
    }
}

