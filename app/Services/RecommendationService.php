<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\QuizResult;
use App\Models\UserActivity;
use App\Models\Material;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\Collection;

class RecommendationService
{
    /**
     * Get recommendations for a user based on behavior and quiz performance
     *
     * Algorithm:
     * 1. High interaction: frequently accessed materials → views_count * 2
     * 2. Weak performance: quiz score < 60 → recommend related materials +3 bonus
     * 3. Combine scores and return top 5 accessible materials
     *
     * @param int $userId The user ID
     * @param int $limit Number of recommendations (default 5)
     * @return Collection
     */
    public function getRecommendations(int $userId, int $limit = 5): Collection
    {
        // Get all materials the user can access
        $accessibleMaterials = $this->getAccessibleMaterials($userId);

        if ($accessibleMaterials->isEmpty()) {
            return collect();
        }

        // Calculate scores for each material
        $scoredMaterials = $accessibleMaterials->map(function ($material) use ($userId) {
            $material->recommendation_score = $this->calculateMaterialScore($material->id, $userId);
            return $material;
        });

        // Sort by recommendation score (descending) and take top N
        return $scoredMaterials
            ->sortByDesc('recommendation_score')
            ->take($limit)
            ->values();
    }

    /**
     * Calculate recommendation score for a material
     *
     * @param int $materialId Material ID
     * @param int $userId User ID
     * @return float
     */
    private function calculateMaterialScore(int $materialId, int $userId): float
    {
        $score = 0;

        // 1. High interaction score (views_count * 2)
        $viewsCount = UserActivity::where('user_id', $userId)
            ->where('material_id', $materialId)
            ->count();

        $score += $viewsCount * 2;

        // 2. Low quiz score bonus (+3 for each related quiz with score < 60)
        $lowQuizCount = QuizResult::where('user_id', $userId)
            ->where('score', '<', 60)
            ->join('quizzes', 'quiz_results.quiz_id', '=', 'quizzes.id')
            ->where('quizzes.class_id', function ($query) use ($materialId) {
                $query->select('class_id')
                    ->from('materials')
                    ->where('id', $materialId);
            })
            ->count();

        $score += $lowQuizCount * 3;

        return $score;
    }

    /**
     * Get materials accessible by the user
     * (public materials or materials from enrolled classes)
     *
     * @param int $userId User ID
     * @return Collection
     */
    private function getAccessibleMaterials(int $userId): Collection
    {
        // Get user's enrolled classes
        $enrolledClassIds = DB::table('enrollments')
            ->where('user_id', $userId)
            ->pluck('class_room_id')
            ->toArray();

        // Get accessible materials
        $materials = Material::where(function ($query) use ($enrolledClassIds) {
            $query->where('access_level', 'public')
                ->orWhere(function ($q) use ($enrolledClassIds) {
                    $q->where('access_level', 'class')
                        ->whereIn('class_id', $enrolledClassIds);
                });
        })
            ->with(['classRoom', 'teacher'])
            ->get();

        return $materials;
    }

    /**
     * Legacy method for backward compatibility
     * Deprecated: Use getRecommendations() instead
     *
     * @param int $userId User ID
     * @param int $limit Number of recommendations
     * @return Collection
     */
    public function recommendForUser(int $userId, int $limit = 6): Collection
    {
        return $this->getRecommendations($userId, $limit);
    }
}
