<?php

namespace App\Http\Controllers;

use App\Services\RecommendationService;
use Illuminate\Http\Request;

class StudentDashboardController extends Controller
{
    protected RecommendationService $recommendationService;

    public function __construct(RecommendationService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
        $this->middleware('auth');
        $this->middleware('role:murid');
    }

    /**
     * Display the student dashboard
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = auth()->user();

        // Get recommended materials for the student
        $recommendedMaterials = $this->recommendationService->getRecommendations($user->id, 5);

        // Get statistics
        $enrolledClassesCount = $user->enrolledClasses->count();
        $quizzesAttempted = $user->answers->groupBy('question_id')->count();
        $learningProgress = min(100, max(0, ($quizzesAttempted ?? 0) * 5));

        return view('student_dashboard', [
            'recommendedMaterials' => $recommendedMaterials,
            'enrolledClassesCount' => $enrolledClassesCount,
            'quizzesAttempted' => $quizzesAttempted,
            'learningProgress' => $learningProgress,
        ]);
    }
}
