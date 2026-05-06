<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Material;
use App\Models\UserActivity;
use App\Models\QuizResult;
use App\Models\Quiz;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        $student1 = User::where('email', 'ahmad@lms.com')->first();
        $student2 = User::where('email', 'nisa@lms.com')->first();

        if (!$student1 || !$student2) return;

        $firstMaterial = Material::first();
        if ($firstMaterial) {
            UserActivity::create(['user_id' => $student1->id, 'material_id' => $firstMaterial->id, 'action' => 'view']);
            UserActivity::create(['user_id' => $student1->id, 'material_id' => $firstMaterial->id, 'action' => 'start']);
            UserActivity::create(['user_id' => $student2->id, 'material_id' => $firstMaterial->id, 'action' => 'view']);
        }

        $quiz1 = Quiz::where('title', 'Web Basics Quiz')->first();
        $quiz2 = Quiz::where('title', 'Laravel Advanced Topics')->first();

        if ($quiz1) {
            QuizResult::create(['user_id' => $student1->id, 'quiz_id' => $quiz1->id, 'score' => 65]);
            QuizResult::create(['user_id' => $student2->id, 'quiz_id' => $quiz1->id, 'score' => 85]);
        }

        if ($quiz2) {
            QuizResult::create(['user_id' => $student1->id, 'quiz_id' => $quiz2->id, 'score' => 55]);
        }
    }
}
