<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LessonSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Lessons for Introduction to Web Development
            [
                'course_id' => 1,
                'title' => 'HTML Basics',
                'description' => 'Learn the fundamentals of HTML markup language',
                'content' => '<h1>HTML Basics</h1><p>HTML is the standard markup language for creating web pages.</p>',
                'lesson_order' => 1,
                'duration' => 60,
                'status' => 'published',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'course_id' => 1,
                'title' => 'CSS Styling',
                'description' => 'Learn how to style HTML elements with CSS',
                'content' => '<h1>CSS Styling</h1><p>CSS is used to style and layout web pages.</p>',
                'lesson_order' => 2,
                'duration' => 90,
                'status' => 'published',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'course_id' => 1,
                'title' => 'JavaScript Fundamentals',
                'description' => 'Introduction to JavaScript programming',
                'content' => '<h1>JavaScript Fundamentals</h1><p>JavaScript adds interactivity to web pages.</p>',
                'lesson_order' => 3,
                'duration' => 120,
                'status' => 'published',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Lessons for Advanced PHP Programming
            [
                'course_id' => 2,
                'title' => 'PHP OOP Concepts',
                'description' => 'Object-Oriented Programming in PHP',
                'content' => '<h1>PHP OOP Concepts</h1><p>Learn classes, objects, inheritance, and polymorphism.</p>',
                'lesson_order' => 1,
                'duration' => 120,
                'status' => 'published',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'course_id' => 2,
                'title' => 'PHP Design Patterns',
                'description' => 'Common design patterns in PHP',
                'content' => '<h1>PHP Design Patterns</h1><p>Singleton, Factory, Observer, and more patterns.</p>',
                'lesson_order' => 2,
                'duration' => 150,
                'status' => 'published',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Lessons for Database Design Fundamentals
            [
                'course_id' => 3,
                'title' => 'Database Normalization',
                'description' => 'Understanding database normalization forms',
                'content' => '<h1>Database Normalization</h1><p>1NF, 2NF, 3NF, and BCNF explained.</p>',
                'lesson_order' => 1,
                'duration' => 90,
                'status' => 'published',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'course_id' => 3,
                'title' => 'SQL Optimization',
                'description' => 'Techniques for optimizing SQL queries',
                'content' => '<h1>SQL Optimization</h1><p>Indexing, query analysis, and performance tuning.</p>',
                'lesson_order' => 2,
                'duration' => 120,
                'status' => 'published',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Lessons for UI/UX Design Principles
            [
                'course_id' => 4,
                'title' => 'User Research Methods',
                'description' => 'Conducting effective user research',
                'content' => '<h1>User Research Methods</h1><p>Interviews, surveys, and usability testing.</p>',
                'lesson_order' => 1,
                'duration' => 75,
                'status' => 'published',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'course_id' => 4,
                'title' => 'Wireframing and Prototyping',
                'description' => 'Creating wireframes and interactive prototypes',
                'content' => '<h1>Wireframing and Prototyping</h1><p>Tools and techniques for design iteration.</p>',
                'lesson_order' => 2,
                'duration' => 90,
                'status' => 'published',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('lessons')->insertBatch($data);
    }
}
