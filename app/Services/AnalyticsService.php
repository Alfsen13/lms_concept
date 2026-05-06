<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\ClassRoom;
use App\Models\Quiz;
use App\Models\QuizResult;
use App\Models\Material;
use App\Models\User;

class AnalyticsService
{
    /**
     * Get teacher dashboard overview
     */
    public function teacherOverview(int $teacherId): array
    {
        // Classes taught
        $classes = ClassRoom::where('teacher_id', $teacherId)->get();

        $totalClasses = $classes->count();

        // Total students across their classes
        $totalStudents = $classes->sum(function ($c) { return $c->students()->count(); });

        // Materials count
        $materialsCount = Material::where('teacher_id', $teacherId)->count();

        // Quiz participation and average scores per quiz
        $quizData = [];
        $quizzes = Quiz::whereIn('class_id', $classes->pluck('id'))->get();
        foreach ($quizzes as $quiz) {
            $enrolled = $quiz->classRoom->students()->count();
            $participants = DB::table('answers')
                ->join('questions', 'answers.question_id', '=', 'questions.id')
                ->where('questions.quiz_id', $quiz->id)
                ->select('answers.user_id')
                ->distinct()
                ->count();

            $avgScore = QuizResult::where('quiz_id', $quiz->id)->avg('score') ?: 0;

            $quizData[] = [
                'quiz_id' => $quiz->id,
                'title' => $quiz->title ?? ('Quiz '.$quiz->id),
                'enrolled' => $enrolled,
                'participants' => $participants,
                'participation_rate' => $enrolled > 0 ? round($participants / $enrolled * 100, 1) : 0,
                'average_score' => round($avgScore, 1),
            ];
        }

        // Enrollment trend (last 30 days)
        $classIds = $classes->pluck('id')->toArray();
        $trend = DB::table('enrollments')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->whereIn('class_id', $classIds)
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'total_classes' => $totalClasses,
            'total_students' => $totalStudents,
            'materials_count' => $materialsCount,
            'quiz_data' => $quizData,
            'enrollment_trend' => $trend->map(fn($r) => ['date' => $r->date, 'count' => $r->count])->values(),
        ];
    }

    /**
     * Get operator/admin dashboard overview
     */
    public function operatorOverview(): array
    {
        $users = DB::table('users')->selectRaw("role, count(*) as count")->groupBy('role')->get();
        $pendingTeachers = DB::table('users')->where('role', 'guru')->where('verified', false)->count();
        $activeClasses = ClassRoom::count();

        return [
            'user_roles' => $users,
            'pending_teachers' => $pendingTeachers,
            'active_classes' => $activeClasses,
        ];
    }

    /**
     * Get students per class (for bar chart)
     */
    public function getStudentsPerClass(): array
    {
        $classesWithStudents = DB::table('classes')
            ->select('classes.id', 'classes.title', DB::raw('count(enrollments.id) as student_count'))
            ->leftJoin('enrollments', 'classes.id', '=', 'enrollments.class_id')
            ->groupBy('classes.id', 'classes.title')
            ->orderByDesc('student_count')
            ->get();

        return [
            'labels' => $classesWithStudents->pluck('title')->toArray(),
            'data' => $classesWithStudents->pluck('student_count')->toArray(),
            'details' => $classesWithStudents->toArray(),
        ];
    }

    /**
     * Get average quiz scores per class
     */
    public function getAverageQuizScores(): array
    {
        $scoresPerClass = DB::table('classes')
            ->select('classes.title', DB::raw('avg(quiz_results.score) as avg_score'), DB::raw('count(quiz_results.id) as total_results'))
            ->leftJoin('quizzes', 'classes.id', '=', 'quizzes.class_id')
            ->leftJoin('quiz_results', 'quizzes.id', '=', 'quiz_results.quiz_id')
            ->groupBy('classes.id', 'classes.title')
            ->orderBy('classes.title')
            ->get();

        return [
            'labels' => $scoresPerClass->pluck('title')->toArray(),
            'data' => $scoresPerClass->map(fn($r) => round($r->avg_score ?? 0, 1))->toArray(),
            'details' => $scoresPerClass->toArray(),
        ];
    }

    /**
     * Get quiz participation count
     */
    public function getQuizParticipation(): array
    {
        $participation = DB::table('quizzes')
            ->select('quizzes.id', 'quizzes.title', DB::raw('count(distinct quiz_results.user_id) as participants'))
            ->leftJoin('quiz_results', 'quizzes.id', '=', 'quiz_results.quiz_id')
            ->groupBy('quizzes.id', 'quizzes.title')
            ->orderByDesc('participants')
            ->limit(10)
            ->get();

        return [
            'labels' => $participation->pluck('title')->toArray(),
            'data' => $participation->pluck('participants')->toArray(),
            'details' => $participation->toArray(),
        ];
    }

    /**
     * Get total users by role
     */
    public function getTotalUsersByRole(): array
    {
        $usersByRole = DB::table('users')
            ->selectRaw('role, count(*) as count')
            ->groupBy('role')
            ->get();

        return [
            'labels' => $usersByRole->pluck('role')->toArray(),
            'data' => $usersByRole->pluck('count')->toArray(),
            'details' => $usersByRole->toArray(),
        ];
    }

    /**
     * Get enrollment trends (last 30 days)
     */
    public function getEnrollmentTrends(): array
    {
        $enrollmentByDate = DB::table('enrollments')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Fill in missing dates with 0
        $allDates = [];
        $dataCounts = [];
        $currentDate = now()->subDays(30)->startOfDay();
        $endDate = now()->startOfDay();

        while ($currentDate <= $endDate) {
            $dateStr = $currentDate->format('Y-m-d');
            $allDates[] = $currentDate->format('M d');
            $count = $enrollmentByDate->firstWhere('date', $dateStr)?->count ?? 0;
            $dataCounts[] = $count;
            $currentDate->addDay();
        }

        return [
            'labels' => $allDates,
            'data' => $dataCounts,
            'details' => $enrollmentByDate->toArray(),
        ];
    }

    /**
     * Get overall dashboard statistics
     */
    public function getDashboardStats(): array
    {
        $totalUsers = User::count();
        $totalClasses = ClassRoom::count();
        $totalEnrollments = DB::table('enrollments')->count();
        $totalQuizzes = Quiz::count();
        $totalMaterials = Material::count();
        $averageQuizScore = QuizResult::avg('score') ?? 0;
        $pendingTeachers = User::where('role', 'guru')->where('verified', false)->count();

        $usersByRole = DB::table('users')
            ->selectRaw('role, count(*) as count')
            ->groupBy('role')
            ->get()
            ->pluck('count', 'role')
            ->toArray();

        return [
            'total_users' => $totalUsers,
            'total_classes' => $totalClasses,
            'total_enrollments' => $totalEnrollments,
            'total_quizzes' => $totalQuizzes,
            'total_materials' => $totalMaterials,
            'average_quiz_score' => round($averageQuizScore, 1),
            'pending_teachers' => $pendingTeachers,
            'users_by_role' => $usersByRole,
            'verified_teachers' => $usersByRole['guru'] ?? 0 - $pendingTeachers,
            'total_students' => $usersByRole['murid'] ?? 0,
        ];
    }
}
