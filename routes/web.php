<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClassRoomController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/admin', [AdminController::class, 'dashboard'])->middleware(['auth', 'role:operator'])->name('admin');
Route::post('/admin/teachers/{teacher}/approve', [AdminController::class, 'approve'])->middleware(['auth', 'role:operator'])->name('admin.approve');
Route::post('/admin/teachers/{teacher}/reject', [AdminController::class, 'reject'])->middleware(['auth', 'role:operator'])->name('admin.reject');
Route::get('/analytics', function () {
    return view('analytics.dashboard');
})->middleware(['auth', 'role:operator'])->name('analytics');

Route::get('/teacher', function () {
    return 'Teacher Dashboard - Only for Verified Teachers';
})->middleware(['auth', 'role:guru'])->name('teacher');

Route::get('/student', [StudentDashboardController::class, 'index'])->middleware(['auth', 'role:murid'])->name('student');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('classes', ClassRoomController::class)->middleware('auth');
Route::post('classes/{class}/join', [ClassRoomController::class, 'join'])->middleware('auth')->name('classes.join');

Route::resource('classes.materials', MaterialController::class)->middleware('auth');

Route::resource('classes.quizzes', QuizController::class)->middleware('auth');
Route::resource('classes.quizzes.questions', QuestionController::class)->middleware('auth');
Route::resource('classes.videos', VideoController::class)->middleware('auth');
Route::post('classes/{class}/videos/{video}/assign', [VideoController::class, 'assignEvent'])->middleware('auth')->name('classes.videos.assign');
Route::post('classes/{class}/videos/{video}/answer', [VideoController::class, 'answerEvent'])->middleware('auth')->name('classes.videos.answer');
Route::get('classes/{class}/videos/{video}/editor', [VideoController::class, 'editor'])->middleware('auth', 'role:guru')->name('classes.videos.editor');

Route::middleware('auth')->prefix('api')->group(function () {
    Route::get('classes/{class}/videos/{video}/events', [\App\Http\Controllers\Api\VideoEventController::class, 'index']);
    Route::post('classes/{class}/videos/{video}/events', [\App\Http\Controllers\Api\VideoEventController::class, 'store'])->middleware('role:guru');
    Route::put('classes/{class}/videos/{video}/events/{event}', [\App\Http\Controllers\Api\VideoEventController::class, 'update'])->middleware('role:guru');
    Route::delete('classes/{class}/videos/{video}/events/{event}', [\App\Http\Controllers\Api\VideoEventController::class, 'destroy'])->middleware('role:guru');

    // Analytics Endpoints
    Route::get('analytics/teacher', [\App\Http\Controllers\Api\AnalyticsController::class, 'teacher'])->middleware('role:guru');
    Route::get('analytics/operator', [\App\Http\Controllers\Api\AnalyticsController::class, 'operator'])->middleware('role:operator');
    Route::get('analytics/classes', [\App\Http\Controllers\Api\AnalyticsController::class, 'classes'])->middleware('role:operator');
    Route::get('analytics/scores', [\App\Http\Controllers\Api\AnalyticsController::class, 'scores'])->middleware('role:operator');
    Route::get('analytics/users', [\App\Http\Controllers\Api\AnalyticsController::class, 'users'])->middleware('role:operator');
    Route::get('analytics/enrollment-trend', [\App\Http\Controllers\Api\AnalyticsController::class, 'enrollmentTrend'])->middleware('role:operator');
    Route::get('analytics/stats', [\App\Http\Controllers\Api\AnalyticsController::class, 'stats'])->middleware('role:operator');

    Route::get('recommendations', [\App\Http\Controllers\Api\RecommendationController::class, 'index'])->middleware('role:murid');
});
Route::post('classes/{class}/quizzes/{quiz}/submit', [QuizController::class, 'submit'])->middleware('auth')->name('classes.quizzes.submit');

require __DIR__.'/auth.php';
