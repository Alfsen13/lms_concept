<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RecommendationController;
use App\Http\Controllers\Api\VideoEventController;
use App\Http\Controllers\Api\AnalyticsController;

Route::middleware('auth:sanctum')->group(function () {
    // User route
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Recommendations API
    Route::get('/recommendations', [RecommendationController::class, 'index']);

    // Video events API
    Route::post('/video-events', [VideoEventController::class, 'store']);
    Route::get('/video-events/{videoId}', [VideoEventController::class, 'show']);

    // Analytics API
    Route::get('/analytics/user-progress', [AnalyticsController::class, 'userProgress']);
    Route::get('/analytics/class-stats/{classId}', [AnalyticsController::class, 'classStats']);
    Route::get('/analytics/quiz-performance', [AnalyticsController::class, 'quizPerformance']);
});
