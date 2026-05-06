<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClassRoom;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Option;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Operator
        $operator = User::create([
            'name' => 'Admin Operator',
            'email' => 'admin@lms.com',
            'password' => bcrypt('password123'),
            'role' => 'operator',
            'verified' => true,
            'email_verified_at' => now(),
        ]);

        // Create Teachers
        $teacher1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@lms.com',
            'password' => bcrypt('password123'),
            'role' => 'guru',
            'verified' => true,
            'email_verified_at' => now(),
        ]);

        $teacher2 = User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti.nurhaliza@lms.com',
            'password' => bcrypt('password123'),
            'role' => 'guru',
            'verified' => false,
            'email_verified_at' => now(),
        ]);

        // Create Students
        $student1 = User::create([
            'name' => 'Ahmad Rahman',
            'email' => 'ahmad@lms.com',
            'password' => bcrypt('password123'),
            'role' => 'murid',
            'verified' => true,
            'email_verified_at' => now(),
        ]);

        $student2 = User::create([
            'name' => 'Nisa Wijaya',
            'email' => 'nisa@lms.com',
            'password' => bcrypt('password123'),
            'role' => 'murid',
            'verified' => true,
            'email_verified_at' => now(),
        ]);

        // Create General User (Guest)
        $general = User::create([
            'name' => 'Guest User',
            'email' => 'guest@lms.com',
            'password' => bcrypt('password123'),
            'role' => 'general',
            'verified' => false,
            'email_verified_at' => now(),
        ]);

        // Create Classes
        $class1 = ClassRoom::create([
            'title' => 'Introduction to Web Development',
            'description' => 'Learn HTML, CSS, and JavaScript basics',
            'teacher_id' => $teacher1->id,
        ]);

        $class2 = ClassRoom::create([
            'title' => 'Advanced Laravel Development',
            'description' => 'Master Laravel framework with real-world examples',
            'teacher_id' => $teacher1->id,
        ]);

        // Create Public Materials
        Material::create([
            'title' => 'Getting Started with Web Dev',
            'content' => 'This comprehensive guide covers HTML5, CSS3, and modern JavaScript. Learn the fundamentals that every web developer needs to know.',
            'type' => 'text',
            'access_level' => 'public',
            'class_id' => $class1->id,
            'teacher_id' => $teacher1->id,
        ]);

        Material::create([
            'title' => 'Web Development Video Tutorial',
            'content' => 'https://www.youtube.com/embed/qz0aGYrrlhU',
            'type' => 'video',
            'access_level' => 'public',
            'class_id' => $class1->id,
            'teacher_id' => $teacher1->id,
        ]);

        Material::create([
            'title' => 'Essential CSS Techniques',
            'content' => 'Learn responsive design, flexbox, grid, and animations with CSS',
            'type' => 'html5',
            'access_level' => 'public',
            'class_id' => $class1->id,
            'teacher_id' => $teacher1->id,
        ]);

        Material::create([
            'title' => 'JavaScript Fundamentals PDF',
            'content' => 'PDF link: https://example.com/js-fundamentals.pdf',
            'type' => 'pdf',
            'access_level' => 'public',
            'class_id' => $class1->id,
            'teacher_id' => $teacher1->id,
        ]);

        Material::create([
            'title' => 'Advanced Laravel Patterns',
            'content' => 'Deep dive into Laravel design patterns and best practices',
            'type' => 'text',
            'access_level' => 'class',
            'class_id' => $class2->id,
            'teacher_id' => $teacher1->id,
        ]);

        // Create Quiz for Class 1
        $quiz1 = Quiz::create([
            'title' => 'Web Basics Quiz',
            'description' => 'Test your knowledge on HTML, CSS, and JavaScript',
            'class_id' => $class1->id,
            'teacher_id' => $teacher1->id,
        ]);

        // Create Questions for Quiz 1
        $question1 = Question::create([
            'question_text' => 'What does HTML stand for?',
            'type' => 'multiple_choice',
            'quiz_id' => $quiz1->id,
        ]);

        Option::create([
            'question_id' => $question1->id,
            'option_text' => 'Hyper Text Markup Language',
            'is_correct' => true,
        ]);

        Option::create([
            'question_id' => $question1->id,
            'option_text' => 'High Tech Modern Language',
            'is_correct' => false,
        ]);

        Option::create([
            'question_id' => $question1->id,
            'option_text' => 'Home Tool Markup Language',
            'is_correct' => false,
        ]);

        Option::create([
            'question_id' => $question1->id,
            'option_text' => 'Hyperlinks and Text Markup Language',
            'is_correct' => false,
        ]);

        $question2 = Question::create([
            'question_text' => 'Which CSS property is used to change the text color?',
            'type' => 'multiple_choice',
            'quiz_id' => $quiz1->id,
        ]);

        Option::create([
            'question_id' => $question2->id,
            'option_text' => 'color',
            'is_correct' => true,
        ]);

        Option::create([
            'question_id' => $question2->id,
            'option_text' => 'text-color',
            'is_correct' => false,
        ]);

        Option::create([
            'question_id' => $question2->id,
            'option_text' => 'font-color',
            'is_correct' => false,
        ]);

        $question3 = Question::create([
            'question_text' => 'Explain the difference between let, const, and var in JavaScript.',
            'type' => 'essay',
            'quiz_id' => $quiz1->id,
        ]);

        // Enroll students in classes
        $class1->students()->attach([$student1->id, $student2->id]);

        // Create Quiz for Class 2
        $quiz2 = Quiz::create([
            'title' => 'Laravel Advanced Topics',
            'description' => 'Test your Laravel expertise',
            'class_id' => $class2->id,
            'teacher_id' => $teacher1->id,
        ]);

        $question4 = Question::create([
            'question_text' => 'What is the purpose of middleware in Laravel?',
            'type' => 'essay',
            'quiz_id' => $quiz2->id,
        ]);
        
        // Activity and quiz results seeder
        $this->call(\Database\Seeders\ActivitySeeder::class);
    }
}
