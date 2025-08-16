<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Assignment;
use Illuminate\Support\Facades\Hash;

class LmsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@logos.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create professor users
        $professor1 = User::create([
            'name' => 'Dr. Maria Silva',
            'email' => 'maria.silva@logos.com',
            'password' => Hash::make('password'),
            'role' => 'professor',
        ]);

        $professor2 = User::create([
            'name' => 'Prof. João Santos',
            'email' => 'joao.santos@logos.com',
            'password' => Hash::make('password'),
            'role' => 'professor',
        ]);

        // Create student users
        $student1 = User::create([
            'name' => 'Ana Costa',
            'email' => 'ana.costa@logos.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        $student2 = User::create([
            'name' => 'Pedro Oliveira',
            'email' => 'pedro.oliveira@logos.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        $student3 = User::create([
            'name' => 'Carla Ferreira',
            'email' => 'carla.ferreira@logos.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        // Create courses
        $course1 = Course::create([
            'name' => 'Introduction to Web Development',
            'description' => 'Learn the fundamentals of web development including HTML, CSS, and JavaScript.',
        ]);

        $course2 = Course::create([
            'name' => 'Advanced Mathematics',
            'description' => 'Advanced mathematical concepts including calculus, linear algebra, and statistics.',
        ]);

        // Assign professors to courses
        $course1->professors()->attach($professor1->id, ['role' => 'professor']);
        $course2->professors()->attach($professor2->id, ['role' => 'professor']);

        // Enroll students in courses
        $course1->students()->attach([$student1->id, $student2->id], ['role' => 'student']);
        $course2->students()->attach([$student2->id, $student3->id], ['role' => 'student']);

        // Create lessons for course 1
        $lesson1 = Lesson::create([
            'course_id' => $course1->id,
            'title' => 'HTML Basics',
            'content' => 'HTML (HyperText Markup Language) is the standard markup language for creating web pages. In this lesson, we will learn about HTML elements, tags, and document structure.',
            'order' => 1,
        ]);

        $lesson2 = Lesson::create([
            'course_id' => $course1->id,
            'title' => 'CSS Fundamentals',
            'content' => 'CSS (Cascading Style Sheets) is used to style and layout web pages. We will cover selectors, properties, and basic styling techniques.',
            'order' => 2,
        ]);

        $lesson3 = Lesson::create([
            'course_id' => $course1->id,
            'title' => 'JavaScript Introduction',
            'content' => 'JavaScript is a programming language that adds interactivity to web pages. Learn about variables, functions, and basic programming concepts.',
            'order' => 3,
        ]);

        // Create lessons for course 2
        $lesson4 = Lesson::create([
            'course_id' => $course2->id,
            'title' => 'Calculus Fundamentals',
            'content' => 'Introduction to calculus concepts including limits, derivatives, and integrals. This foundation is essential for advanced mathematics.',
            'order' => 1,
        ]);

        $lesson5 = Lesson::create([
            'course_id' => $course2->id,
            'title' => 'Linear Algebra Basics',
            'content' => 'Study of vectors, matrices, and linear transformations. These concepts are fundamental in many areas of mathematics and science.',
            'order' => 2,
        ]);

        // Create assignments
        $assignment1 = Assignment::create([
            'lesson_id' => $lesson1->id,
            'title' => 'Create Your First HTML Page',
            'description' => 'Create a simple HTML page that includes a title, heading, paragraph, and a list. Use proper HTML structure and semantic elements.',
            'due_date' => now()->addDays(7),
            'max_grade' => 100,
        ]);

        $assignment2 = Assignment::create([
            'lesson_id' => $lesson2->id,
            'title' => 'Style Your HTML Page',
            'description' => 'Add CSS styling to your HTML page. Include colors, fonts, spacing, and basic layout. Make it visually appealing.',
            'due_date' => now()->addDays(14),
            'max_grade' => 100,
        ]);

        $assignment3 = Assignment::create([
            'lesson_id' => $lesson4->id,
            'title' => 'Calculus Problem Set',
            'description' => 'Solve the following calculus problems. Show all your work and explain your reasoning. Problems cover limits and basic derivatives.',
            'due_date' => now()->addDays(10),
            'max_grade' => 100,
        ]);

        // Create some sample submissions
        $submission1 = \App\Models\Submission::create([
            'assignment_id' => $assignment1->id,
            'user_id' => $student1->id,
            'content' => 'I created an HTML page with a title "My First Web Page", a main heading "Welcome to My Website", a paragraph about web development, and an unordered list with three items about what I learned.',
            'submitted_at' => now()->subDays(2),
        ]);

        $submission2 = \App\Models\Submission::create([
            'assignment_id' => $assignment1->id,
            'user_id' => $student2->id,
            'content' => 'My HTML page includes a title, heading, paragraph about learning HTML, and an ordered list with steps to create a web page.',
            'submitted_at' => now()->subDays(1),
        ]);

        // Grade one submission
        $submission1->update([
            'grade' => 85,
            'feedback' => 'Great work! Your HTML structure is correct and you used semantic elements properly. Consider adding more content to make the page more informative.',
            'graded_at' => now(),
        ]);

        $this->command->info('LMS system seeded successfully!');
        $this->command->info('Admin: admin@logos.com / password');
        $this->command->info('Professor: maria.silva@logos.com / password');
        $this->command->info('Student: ana.costa@logos.com / password');
    }
}
