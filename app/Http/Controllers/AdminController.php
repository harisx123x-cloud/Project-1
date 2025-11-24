<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\ExamSubmission;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        try {
            $adminId = Auth::id();

            // User Statistics (Total system users, not filtered)
            $totalStudents = User::where('role', 'student')->count();
            $totalAdmins = User::where('role', 'admin')->count();
            $recentStudents = User::where('role', 'student')
                ->where('created_at', '>=', Carbon::now()->subDays(30))
                ->count();

            // Exam Statistics (FILTERED BY ADMIN)
            $totalExams = Exam::where('created_by', $adminId)->count();
            $activeExams = Exam::where('created_by', $adminId)
                ->where(function ($query) {
                    $query->where('end_time', '>=', Carbon::now())
                        ->orWhereNull('end_time');
                })
                ->count();
            
            $examsWithSubmissions = ExamSubmission::whereIn('exam_id', 
                Exam::where('created_by', $adminId)->pluck('id')
            )->distinct('exam_id')->count('exam_id');
            
            $totalExamSubmissions = ExamSubmission::whereIn('exam_id',
                Exam::where('created_by', $adminId)->pluck('id')
            )->count();
            
            $averageExamScore = ExamSubmission::whereIn('exam_id',
                Exam::where('created_by', $adminId)->pluck('id')
            )->whereNotNull('total_score')->avg('total_score');
            
            $releasedResults = ExamSubmission::whereIn('exam_id',
                Exam::where('created_by', $adminId)->pluck('id')
            )->where('is_released', true)->count();
            
            $pendingGrading = ExamSubmission::whereIn('exam_id',
                Exam::where('created_by', $adminId)->pluck('id')
            )->where('is_fully_graded', false)->count();

            // Assignment Statistics (FILTERED BY ADMIN)
            $totalAssignments = Assignment::where('created_by', $adminId)->count();
            $totalAssignmentSubmissions = Submission::whereIn('assignment_id',
                Assignment::where('created_by', $adminId)->pluck('id')
            )->count();
            $pendingReview = Submission::whereIn('assignment_id',
                Assignment::where('created_by', $adminId)->pluck('id')
            )->where('status', 'Menunggu Semakan')->count();
            $averageAssignmentScore = Submission::whereIn('assignment_id',
                Assignment::where('created_by', $adminId)->pluck('id')
            )->whereNotNull('marks')->avg('marks');

            // Recent Exams (FILTERED BY ADMIN)
            $recentExams = Exam::where('created_by', $adminId)
                ->withCount(['submissions', 'questions'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            // Recent Assignments (FILTERED BY ADMIN)
            $recentAssignments = Assignment::where('created_by', $adminId)
                ->withCount('submissions')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            // Top Students by Exam Performance (from this admin's exams only)
            $topStudents = ExamSubmission::whereIn('exam_id',
                Exam::where('created_by', $adminId)->pluck('id')
            )
                ->select('user_id', DB::raw('AVG(total_score) as avg_score'))
                ->whereNotNull('total_score')
                ->groupBy('user_id')
                ->orderBy('avg_score', 'desc')
                ->take(5)
                ->with('user')
                ->get();

            // Submission Trends (last 7 days - FILTERED BY ADMIN)
            $submissionTrends = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                
                $examSubs = ExamSubmission::whereIn('exam_id',
                    Exam::where('created_by', $adminId)->pluck('id')
                )->whereDate('submitted_at', $date->format('Y-m-d'))->count();
                
                $assignmentSubs = Submission::whereIn('assignment_id',
                    Assignment::where('created_by', $adminId)->pluck('id')
                )->whereDate('created_at', $date->format('Y-m-d'))->count();

                $submissionTrends[] = [
                    'date' => $date->format('d M'),
                    'exams' => $examSubs,
                    'assignments' => $assignmentSubs,
                ];
            }

            $dbError = false;
        } catch (\Throwable $e) {
            Log::error('AdminController@index DB error: ' . $e->getMessage());

            // Provide default values
            $totalStudents = $totalAdmins = $recentStudents = 0;
            $totalExams = $activeExams = $examsWithSubmissions = $totalExamSubmissions = 0;
            $averageExamScore = $releasedResults = $pendingGrading = 0;
            $totalAssignments = $totalAssignmentSubmissions = $pendingReview = 0;
            $averageAssignmentScore = 0;
            $recentExams = $recentAssignments = $topStudents = collect();
            $submissionTrends = [];
            $dbError = true;
        }

        return view('admin.dashboard', compact(
            'totalStudents', 'totalAdmins', 'recentStudents',
            'totalExams', 'activeExams', 'examsWithSubmissions', 'totalExamSubmissions',
            'averageExamScore', 'releasedResults', 'pendingGrading',
            'totalAssignments', 'totalAssignmentSubmissions', 'pendingReview', 'averageAssignmentScore',
            'recentExams', 'recentAssignments', 'topStudents', 'submissionTrends',
            'dbError'
        ));
    }
}

