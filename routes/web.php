<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentExamController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentAssignmentController;

// ==============================
// 🏠 Halaman Utama
// ==============================
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

// ==============================
// 👨‍🎓 Pelajar
// ==============================
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/student/dashboard', [StudentController::class, 'index'])->name('student.dashboard');
    Route::get('/student/assignment', [\App\Http\Controllers\StudentAssignmentController::class, 'index'])->name('student.assignment');
    Route::post('/student/assignment/{id}', [\App\Http\Controllers\StudentAssignmentController::class, 'store'])->name('student.assignment.store');
    Route::get('/student/assignment/download/{id}', [\App\Http\Controllers\StudentAssignmentController::class, 'download'])->name('student.assignment.download');

    // Exam routes
    Route::get('/student/exam', [StudentExamController::class, 'index'])->name('student.exam.index');
    Route::get('/student/exam/{exam}', [StudentExamController::class, 'show'])->name('student.exam.show');
    Route::post('/student/exam/{exam}/submit', [StudentExamController::class, 'submit'])->name('student.exam.submit');

    // Exam results routes
    Route::get('/student/results', [StudentExamController::class, 'results'])->name('student.exam.results');
    Route::get('/student/results/{exam}', [StudentExamController::class, 'resultDetail'])->name('student.exam.resultDetail');
});

// ==============================
// 👨‍🏫 Admin
// ==============================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // User Management
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/create', [AdminUserController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users', [AdminUserController::class, 'store'])->name('admin.users.store');
    Route::get('/admin/users/{user}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');

    Route::get('/admin/allowed-emails', [\App\Http\Controllers\AllowedEmailController::class, 'index'])->name('admin.allowed_emails');
    Route::post('/admin/allowed-emails', [\App\Http\Controllers\AllowedEmailController::class, 'store'])->name('admin.allowed_emails.store');
    Route::delete('/admin/allowed-emails/{id}', [\App\Http\Controllers\AllowedEmailController::class, 'destroy'])->name('admin.allowed_emails.destroy');
      Route::get('/admin/assignments', [\App\Http\Controllers\AdminAssignmentController::class, 'index'])->name('admin.assignments');
    Route::post('/admin/assignments', [\App\Http\Controllers\AdminAssignmentController::class, 'store'])->name('admin.assignments.store');
    Route::get('/admin/assignments/{id}/edit', [\App\Http\Controllers\AdminAssignmentController::class, 'edit'])->name('admin.assignments.edit');
    Route::put('/admin/assignments/{id}', [\App\Http\Controllers\AdminAssignmentController::class, 'update'])->name('admin.assignments.update');
    Route::delete('/admin/assignments/{id}', [\App\Http\Controllers\AdminAssignmentController::class, 'destroy'])->name('admin.assignments.destroy');
    Route::get('/admin/assignments/{id}/submissions', [\App\Http\Controllers\AdminAssignmentController::class, 'submissions'])->name('admin.assignments.submissions');
    Route::post('/admin/submissions/{id}/mark', [\App\Http\Controllers\AdminAssignmentController::class, 'mark'])->name('admin.submissions.mark');
    Route::get('/admin/exams', [App\Http\Controllers\AdminExamController::class, 'index'])->name('admin.exams.index');
    Route::get('/admin/exams/create', [App\Http\Controllers\AdminExamController::class, 'create'])->name('admin.exams.create');
    Route::post('/admin/exams', [App\Http\Controllers\AdminExamController::class, 'store'])->name('admin.exams.store');
    Route::get('/admin/exams/{exam}/add-question', [App\Http\Controllers\AdminExamController::class, 'addQuestion'])->name('admin.exams.addQuestion');
    Route::post('/admin/exams/{exam}/add-question', [App\Http\Controllers\AdminExamController::class, 'storeQuestion'])->name('admin.exams.storeQuestion');
    Route::delete('/admin/exams/{id}', [App\Http\Controllers\AdminExamController::class, 'destroy'])->name('admin.exams.destroy');

    // Exam Submissions Review
    Route::get('/admin/exams/{exam}/submissions', [\App\Http\Controllers\AdminExamReviewController::class, 'submissions'])->name('admin.exams.submissions');
    // Download marks PDF
    Route::get('/admin/exams/{exam}/download-marks', [\App\Http\Controllers\AdminExamReviewController::class, 'downloadMarksPdf'])->name('admin.exams.downloadMarks');
    Route::get('/admin/exams/{exam}/submissions/{user}', [\App\Http\Controllers\AdminExamReviewController::class, 'review'])->name('admin.exams.review');
    Route::post('/admin/exams/answers/{answer}/grade', [\App\Http\Controllers\AdminExamReviewController::class, 'gradeAnswer'])->name('admin.exams.gradeAnswer');
    Route::post('/admin/exams/{exam}/submissions/{user}/release', [\App\Http\Controllers\AdminExamReviewController::class, 'releaseMarks'])->name('admin.exams.releaseMarks');
    Route::post('/admin/exams/{exam}/release-all', [\App\Http\Controllers\AdminExamReviewController::class, 'releaseAllMarks'])->name('admin.exams.releaseAllMarks');
});


// ==============================
// 🔐 Authentication (Laravel Breeze)
// ==============================
require __DIR__.'/auth.php';

// ==============================
// ⚙️ Profile (Default Breeze)
// ==============================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Media preview & download (authenticated)
    Route::get('/media/{mediaId}/view', [\App\Http\Controllers\AdminAssignmentController::class, 'viewMedia'])->name('media.view');
    Route::get('/media/{mediaId}/download', [\App\Http\Controllers\AdminAssignmentController::class, 'downloadMedia'])->name('media.download');
});
