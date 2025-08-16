<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Assignment;
use App\Models\CourseUser;

class LmsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $professor = User::create([
            'name' => 'Dr. Sarah Johnson',
            'email' => 'professor@example.com',
            'password' => bcrypt('password'),
            'role' => 'professor',
        ]);

        $student = User::create([
            'name' => 'John Student',
            'email' => 'student@example.com',
            'password' => bcrypt('password'),
            'role' => 'student',
        ]);

        // Create sample course
        $course = Course::create([
            'name' => 'Introduction to Web Development',
            'description' => 'Learn the fundamentals of web development including HTML, CSS, and JavaScript.',
        ]);

        // Enroll professor and student
        CourseUser::create([
            'user_id' => $professor->id,
            'course_id' => $course->id,
            'role' => 'professor',
        ]);

        CourseUser::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'role' => 'student',
        ]);

        // Create sample lessons with video content
        $lesson1 = Lesson::create([
            'course_id' => $course->id,
            'title' => 'HTML Basics',
            'content' => 'HTML is the foundation of web development. Learn about elements, tags, and document structure.',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', // Sample video
            'duration_minutes' => 45,
            'learning_objectives' => 'Understand HTML structure, learn basic tags, create simple web pages',
            'order' => 1,
        ]);

        $lesson2 = Lesson::create([
            'course_id' => $course->id,
            'title' => 'CSS Styling',
            'content' => 'CSS makes your HTML beautiful. Learn about selectors, properties, and layouts.',
            'video_url' => 'https://www.youtube.com/watch?v=1PnVor36_40', // Sample video
            'duration_minutes' => 60,
            'learning_objectives' => 'Master CSS selectors, understand box model, create responsive layouts',
            'order' => 2,
        ]);

        $lesson3 = Lesson::create([
            'course_id' => $course->id,
            'title' => 'JavaScript Fundamentals',
            'content' => 'JavaScript adds interactivity to your websites. Learn variables, functions, and DOM manipulation.',
            'video_url' => 'https://www.youtube.com/watch?v=W6NZfCO5SIk', // Sample video
            'duration_minutes' => 75,
            'learning_objectives' => 'Understand JavaScript syntax, work with functions, manipulate DOM elements',
            'order' => 3,
        ]);

        // Create sample assignments
        Assignment::create([
            'lesson_id' => $lesson1->id,
            'title' => 'Build Your First Webpage',
            'description' => 'Create a simple HTML page with your personal information and interests.',
            'due_date' => now()->addDays(7),
            'max_grade' => 100,
        ]);

        Assignment::create([
            'lesson_id' => $lesson2->id,
            'title' => 'Style Your Webpage',
            'description' => 'Add CSS styling to your HTML page to make it visually appealing.',
            'due_date' => now()->addDays(14),
            'max_grade' => 100,
        ]);

        Assignment::create([
            'lesson_id' => $lesson3->id,
            'title' => 'Interactive Elements',
            'description' => 'Add JavaScript functionality to your webpage with interactive features.',
            'due_date' => now()->addDays(21),
            'max_grade' => 100,
        ]);

        $this->command->info('Sample LMS data created successfully!');
        $this->command->info('Admin: admin@example.com / password');
        $this->command->info('Professor: professor@example.com / password');
        $this->command->info('Student: student@example.com / password');
    }
}
