<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\AnalyticsService;

class AnalyticsController extends Controller
{
    protected AnalyticsService $service;

    public function __construct(AnalyticsService $service)
    {
        $this->service = $service;
    }

    /**
     * Get teacher overview data
     * GET /api/analytics/teacher
     */
    public function teacher(Request $request)
    {
        $this->middleware('auth');
        $data = $this->service->teacherOverview($request->user()->id);
        return response()->json($data);
    }

    /**
     * Get operator/admin overview data
     * GET /api/analytics/operator
     */
    public function operator(Request $request)
    {
        $data = $this->service->operatorOverview();
        return response()->json($data);
    }

    /**
     * Get students per class data (for bar chart)
     * GET /api/analytics/classes
     */
    public function classes()
    {
        $data = $this->service->getStudentsPerClass();
        return response()->json($data);
    }

    /**
     * Get quiz scores and participation data
     * GET /api/analytics/scores
     */
    public function scores()
    {
        $avgScores = $this->service->getAverageQuizScores();
        $participation = $this->service->getQuizParticipation();

        return response()->json([
            'average_scores' => $avgScores,
            'participation' => $participation,
        ]);
    }

    /**
     * Get user statistics
     * GET /api/analytics/users
     */
    public function users()
    {
        $usersByRole = $this->service->getTotalUsersByRole();

        return response()->json([
            'by_role' => $usersByRole,
        ]);
    }

    /**
     * Get enrollment trend data
     * GET /api/analytics/enrollment-trend
     */
    public function enrollmentTrend()
    {
        $data = $this->service->getEnrollmentTrends();
        return response()->json($data);
    }

    /**
     * Get overall dashboard statistics
     * GET /api/analytics/stats
     */
    public function stats()
    {
        $data = $this->service->getDashboardStats();
        return response()->json($data);
    }
}
