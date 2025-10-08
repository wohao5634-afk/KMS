<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DeanSettingsController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\EvaluatorSettingsController;
use App\Http\Controllers\FacultyResearchController;
use App\Http\Controllers\DeanResearchController;
use App\Http\Controllers\EvaluatorResearchController;
use App\Http\Controllers\DeanDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EvaluatorDashboardController;
use App\Http\Controllers\FacultyDashboardController;
use App\Http\Controllers\DeanGenerateReportController;
use App\Http\Controllers\FacultySettingsController;
use App\Http\Controllers\FacultySyllabusController;
use App\Http\Controllers\EvaluatorSyllabusController;
use App\Http\Controllers\DeanSyllabusController;
use App\Http\Controllers\DeanGenerateSyllabusController;
use App\Http\Controllers\FacultyExamController;
use App\Http\Controllers\EvaluatorExamController;
use App\Http\Controllers\DeanExamController;
use App\Http\Controllers\DeanGenerateExamController;
use App\Http\Controllers\AccountAdminController;
use Illuminate\Support\Facades\URL;
use Illuminate\Http\Request;
use App\Http\Controllers\AccountApprovalController;

// Homepage (Dashboard)
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Show login form
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');

// Handle login form submission
Route::post('/login', [LoginController::class, 'login']);

// Show signup form
Route::get('/signup', [RegisterController::class, 'showSignupForm'])->name('signup');

// Handle signup submission
Route::post('/signup', [RegisterController::class, 'signup'])->name('signup.post');

// Dean Dashboard
Route::get('/dean-dashboard', [DeanDashboardController::class, 'index'])->name('dean.dashboard')->middleware(['auth','verified']);

// Faculty Dashboard
Route::get('/faculty-dashboard', [FacultyDashboardController::class, 'index'])->name('faculty.dashboard')->middleware(['auth','verified']);

// Evaluator Dashboard
Route::get('/evaluator-dashboard', [EvaluatorDashboardController::class, 'index'])->name('evaluator.dashboard')->middleware(['auth','verified']);

// Dean Settings
Route::get('/account-settings', function () {
    return view('account-settings');
})->name('account.settings')->middleware(['auth','verified']);

// Faculty Settings
Route::get('/faculty-settings', function () {
    return view('faculty-settings');
})->name('settings.faculty')->middleware(['auth','verified']);

// Evaluator Settings
Route::get('/evaluator-settings', function () {
    return view('evaluator-settings');
})->name('settings.evaluator')->middleware(['auth','verified']);

// Dean Edit Settings Page
Route::get('/dean-settings/edit', function () {
    return view('dean-settings-edit');
})->name('dean.settings.edit')->middleware(['auth','verified']);

// Dean Settings Update Route (POST)
Route::post('/dean-settings/update', [DeanSettingsController::class, 'update'])->name('dean.settings.update')->middleware(['auth','verified']);

// Show Faculty Settings Edit Form
Route::get('/faculty-settings/edit', function () {
    return view('faculty-settings-edit');
})->name('faculty.settings.edit')->middleware(['auth','verified']);

// Handle Faculty Settings Update
Route::post('/faculty-settings/update', [FacultyController::class, 'updateFacultySettings'])->name('faculty.settings.update')->middleware(['auth','verified']);

// Evaluator Edit Settings Page
Route::get('/evaluator-settings/edit', function () {
    return view('evaluator-settings-edit');
})->name('evaluator.settings.edit')->middleware(['auth','verified']);

// Evaluator Settings Update Route (POST)
Route::post('/evaluator-settings/update', [EvaluatorSettingsController::class, 'update'])
    ->name('evaluator.settings.update')
    ->middleware(['auth','verified']);

// Faculty Research Repository Routes
Route::middleware(['auth','verified'])->group(function () {
    // Display research list
    Route::get('/faculty-research', [FacultyResearchController::class, 'index'])->name('faculty.research');
    // Store new research
    Route::post('/faculty-research/store', [FacultyResearchController::class, 'store'])->name('faculty.research.store');
    // Update existing research
    Route::put('/faculty-research/{id}/update', [FacultyResearchController::class, 'update'])->name('faculty.research.update');
    // Delete research
    Route::delete('/faculty-research/{id}/delete', [FacultyResearchController::class, 'destroy'])->name('faculty.research.delete');
    // Download research
    Route::get('/faculty-research/download/{id}', [FacultyResearchController::class, 'download'])->name('faculty.research.download');
    // View research
    Route::get('/faculty-research/view/{id}', [FacultyResearchController::class, 'view'])->name('faculty.research.view');
    // Search research (AJAX)
    Route::get('/faculty/research/search', [FacultyResearchController::class, 'search'])->name('faculty.research.search');
});

Route::get('/dean-research', [DeanResearchController::class, 'index'])->name('dean.research')->middleware(['auth','verified']);
Route::put('/dean-research/{id}/update', [DeanResearchController::class, 'update'])->name('dean.research.update')->middleware(['auth','verified']);

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth','verified'])->group(function () {
    Route::get('/evaluator-research', [EvaluatorResearchController::class, 'index'])->name('evaluator.research');
    Route::put('/evaluator-research/{id}/comment', [EvaluatorResearchController::class, 'comment'])->name('evaluator.research.comment');
});

Route::middleware(['auth','verified'])->group(function () {
    Route::get('/dean/generate-research', [DeanGenerateReportController::class, 'index'])->name('dean.generate.research');
    Route::get('/dean/generate-research/export', [DeanGenerateReportController::class, 'export'])->name('dean.generate.research.export');
});

Route::get('/dean/research/export', [DeanGenerateReportController::class, 'export'])
    ->name('dean.generate.research.export');

Route::post('/faculty/settings/update', [FacultySettingsController::class, 'update'])->name('faculty.settings.update')->middleware(['auth','verified']);

Route::post('/faculty/settings/update', [FacultySettingsController::class, 'update'])->name('faculty.settings.update')->middleware(['auth','verified']);

// UPDATED: Research by area routes - Dean dashboard now uses area for approved research
Route::get('/dean/research-by-area/{area}', [DeanDashboardController::class, 'getResearchByArea']);
Route::get('/evaluator/research-by-area/{area}', [EvaluatorDashboardController::class, 'getResearchByArea']);
Route::get('/faculty/research-by-area/{area}', [FacultyDashboardController::class, 'getResearchByArea']);
Route::get('/dashboard/research-by-area/{area}', [DashboardController::class, 'getResearchByArea']);

// Faculty syllabus routes
Route::get('/faculty/syllabus', [FacultySyllabusController::class, 'index'])->name('faculty.syllabus')->middleware(['auth','verified']);
Route::post('/faculty/syllabus/store', [FacultySyllabusController::class, 'store'])->name('faculty.syllabus.store')->middleware(['auth','verified']);
Route::get('/faculty/syllabus/view/{id}', [FacultySyllabusController::class, 'view'])->name('faculty.syllabus.view')->middleware(['auth','verified']);
Route::get('/faculty/syllabus/download/{id}', [FacultySyllabusController::class, 'download'])->name('faculty.syllabus.download')->middleware(['auth','verified']);
Route::get('/faculty/syllabus/edit/{id}', [FacultySyllabusController::class, 'edit'])->name('faculty.syllabus.edit')->middleware(['auth','verified']);
Route::delete('/faculty/syllabus/delete/{id}', [FacultySyllabusController::class, 'destroy'])->name('faculty.syllabus.delete')->middleware(['auth','verified']);
Route::put('/faculty-syllabus/{id}/update', [FacultySyllabusController::class, 'update'])->name('faculty.syllabus.update')->middleware(['auth','verified']);

// Evaluator syllabus routes
Route::get('/evaluator/syllabus', [EvaluatorSyllabusController::class, 'index'])->name('evaluator.syllabus')->middleware(['auth','verified']);
Route::put('/evaluator/syllabus/comment/{id}', [EvaluatorSyllabusController::class, 'comment'])->name('evaluator.syllabus.comment')->middleware(['auth','verified']);

// Dean syllabus routes
Route::middleware(['auth','verified'])->group(function () {
    Route::get('/dean/syllabus', [DeanSyllabusController::class, 'index'])
         ->name('dean.syllabus');

    Route::put('/dean/syllabus/update/{id}', [DeanSyllabusController::class, 'update'])->name('dean.syllabus.update');
});

Route::get('/dean/syllabus/download/{id}', [DeanSyllabusController::class, 'download'])->name('dean.syllabus.download')->middleware(['auth','verified']);

// Dean Generate Syllabus Page
Route::get('/dean/generate-syllabus', [DeanGenerateSyllabusController::class, 'index'])
    ->name('dean.generate.syllabus')->middleware(['auth','verified']);

// Dean Export Syllabus (PDF Export)
Route::get('/dean/generate-syllabus/export', [DeanGenerateSyllabusController::class, 'export'])
    ->name('dean.generate.syllabus.export')->middleware(['auth','verified']);

// Fetch syllabus by course title for modal
Route::get('/dean/syllabus-by-course/{courseTitle}', function($courseTitle) {
    $syllabuses = \App\Models\Syllabus::where('status', 'Approved')
                        ->where('course_title', $courseTitle)
                        ->get(['id','course_code','course_title','instructor','semester','academic_year','status']);
    return response()->json($syllabuses);
});

// New: Syllabus by course for modal
Route::get('/faculty/syllabus-by-course/{courseTitle}', [FacultyDashboardController::class, 'getSyllabusByCourse']);
Route::get('/evaluator/syllabus-by-course/{courseTitle}', [EvaluatorDashboardController::class, 'getSyllabusByCourse']);

// Faculty Exam Routes
Route::middleware(['auth','verified'])->group(function () {
    Route::get('/faculty/exam', [FacultyExamController::class, 'index'])->name('faculty.exam');
    Route::post('/faculty/exam/store', [FacultyExamController::class, 'store'])->name('faculty.exam.store');
    Route::get('/faculty/exam/view/{id}', [FacultyExamController::class, 'view'])->name('faculty.exam.view');
    Route::get('/faculty/exam/download/{id}', [FacultyExamController::class, 'download'])->name('faculty.exam.download');
    Route::get('/faculty/exam/edit/{id}', [FacultyExamController::class, 'edit'])->name('faculty.exam.edit');
    Route::put('/faculty/exam/update/{id}', [FacultyExamController::class, 'update'])->name('faculty.exam.update');
    Route::delete('/faculty/exam/delete/{id}', [FacultyExamController::class, 'destroy'])->name('faculty.exam.delete');
});

// Evaluator exam routes
Route::get('/evaluator/exam', [EvaluatorExamController::class, 'index'])->name('evaluator.exam')->middleware(['auth','verified']);
Route::put('/evaluator/exam/comment/{id}', [EvaluatorExamController::class, 'comment'])->name('evaluator.exam.comment')->middleware(['auth','verified']);
Route::get('/evaluator/exam/view/{id}', [EvaluatorExamController::class, 'view'])->name('evaluator.exam.view')->middleware(['auth','verified']);
Route::get('/evaluator/exam/download/{id}', [EvaluatorExamController::class, 'download'])->name('evaluator.exam.download')->middleware(['auth','verified']);

// Dean exam routes
Route::middleware(['auth','verified'])->group(function () {
    Route::get('/dean/exam', [DeanExamController::class, 'index'])->name('dean.exam');
    Route::put('/dean/exam/update/{id}', [DeanExamController::class, 'update'])->name('dean.exam.update');
    Route::get('/dean/exam/download/{id}', [DeanExamController::class, 'download'])->name('dean.exam.download');
    Route::get('/dean/exam/view/{id}', [DeanExamController::class, 'view'])->name('dean.exam.view');
    Route::delete('/dean/exam/{id}', [DeanExamController::class, 'destroy'])->name('dean.exam.delete');
});

// Dean Generate Exam Page
Route::get('/dean/generate-exam', [DeanGenerateExamController::class, 'index'])
    ->name('dean.generate.exam')->middleware(['auth','verified']);

// Dean Export Exam (PDF Export)
Route::get('/dean/generate-exam/export', [DeanGenerateExamController::class, 'export'])
    ->name('dean.generate.exam.export')->middleware(['auth','verified']);

// Dean Dashboard AJAX Routes
Route::get('/dean/research-by-status/{status}', [DeanDashboardController::class, 'getResearchByStatus']);
Route::get('/dean/syllabus-by-status/{status}', [DeanDashboardController::class, 'getSyllabusByStatus']);
Route::get('/dean/exam-by-status/{status}', [DeanDashboardController::class, 'getExamByStatus']);

// Evaluator Dashboard AJAX
Route::get('/evaluator/research-by-status/{status}', [EvaluatorDashboardController::class, 'getResearchByStatus']);
Route::get('/evaluator/syllabus-by-status/{status}', [EvaluatorDashboardController::class, 'getSyllabusByStatus']);
Route::get('/evaluator/exam-by-status/{status}', [EvaluatorDashboardController::class, 'getExamByStatus']);

// Dashboard - UPDATED WITH NEW ROUTES FOR DASHBOARD FUNCTIONALITY
Route::get('/dashboard', [DashboardController::class, 'index']);
Route::get('/dashboard/research-by-status/{status}', [DashboardController::class, 'getResearchByStatus']);
Route::get('/dashboard/syllabus-by-status/{status}', [DashboardController::class, 'getSyllabusByStatus']);
Route::get('/dashboard/exam-by-status/{status}', [DashboardController::class, 'getExamByStatus']);

// NEW: Dashboard routes for test questions and TOS by type
Route::get('/dashboard/test-questions-by-type/{examType}', [DashboardController::class, 'getTestQuestionsByType']);
Route::get('/dashboard/tos-by-type/{examType}', [DashboardController::class, 'getTOSByType']);

// Faculty Dashboard routes
Route::get('/faculty/research-by-area/{area}', [FacultyDashboardController::class, 'getResearchByArea']);
Route::get('/faculty/syllabus-by-status/{status}', [FacultyDashboardController::class, 'getSyllabusByStatus']);
Route::get('/faculty/test-questions-by-type/{examType}', [FacultyDashboardController::class, 'getTestQuestionsByType']);
Route::get('/faculty/tos-by-type/{examType}', [FacultyDashboardController::class, 'getTOSByType']);

// Duplicated evaluator exam routes (kept as in your file)
Route::get('/evaluator/exam', [EvaluatorExamController::class, 'index'])->name('evaluator.exam');
Route::put('/evaluator/exam/{id}/comment', [EvaluatorExamController::class, 'comment'])->name('evaluator.exam.comment');
Route::get('/evaluator/exam/{id}/download', [EvaluatorExamController::class, 'download'])->name('evaluator.exam.download');

// routes/web.php
Route::prefix('evaluator')->middleware(['auth','verified'])->group(function () {
    Route::get('/dashboard', [EvaluatorDashboardController::class, 'index'])->name('evaluator.dashboard');

    // New endpoints used by the modals
    Route::get('/research-by-area/{area}', [EvaluatorDashboardController::class, 'getResearchByArea']);
    Route::get('/syllabus-by-status/{status}', [EvaluatorDashboardController::class, 'getSyllabusByStatus']);
    Route::get('/test-questions-by-type/{examType}', [EvaluatorDashboardController::class, 'getTestQuestionsByType']);
    Route::get('/tos-by-type/{examType}', [EvaluatorDashboardController::class, 'getTOSByType']);

    // Optional legacy
    Route::get('/research-by-status/{status}', [EvaluatorDashboardController::class, 'getResearchByStatus']);
    Route::get('/exam-by-status/{status}', [EvaluatorDashboardController::class, 'getExamByStatus']);
});

// Dean (duplicate set retained)
Route::get('/dean/syllabus', [DeanSyllabusController::class, 'index'])->name('dean.syllabus');
Route::put('/dean/syllabus/{id}', [DeanSyllabusController::class, 'update'])->name('dean.syllabus.update');
Route::get('/dean/syllabus/{id}/download', [DeanSyllabusController::class, 'download'])->name('dean.syllabus.download');
Route::get('/dean/syllabus/{id}/view', [DeanSyllabusController::class, 'view'])->name('dean.syllabus.view');

// Evaluator (duplicate set retained)
Route::get('/evaluator/syllabus', [EvaluatorSyllabusController::class, 'index'])->name('evaluator.syllabus');
Route::put('/evaluator/syllabus/{id}/comment', [EvaluatorSyllabusController::class, 'comment'])->name('evaluator.syllabus.comment');

Route::delete('/dean/research/{id}', [DeanResearchController::class, 'destroy'])->name('dean.research.destroy');

// Admin approval links (signed, public)
Route::get('/accounts/approve/{user}', [AccountApprovalController::class, 'approve'])
    ->middleware('signed')
    ->name('accounts.approve');

Route::get('/accounts/reject/{user}', [AccountApprovalController::class, 'reject'])
    ->middleware('signed')
    ->name('accounts.reject');

    Route::middleware(['auth'])->group(function () {
    Route::get('/dean/remove-accounts', [AccountAdminController::class, 'index'])
        ->name('dean.accounts.index');

    Route::post('/dean/remove-accounts/{user}/disable', [AccountAdminController::class, 'disable'])
        ->name('dean.accounts.disable');

    Route::post('/dean/remove-accounts/{user}/enable', [AccountAdminController::class, 'enable'])
        ->name('dean.accounts.enable');
});
