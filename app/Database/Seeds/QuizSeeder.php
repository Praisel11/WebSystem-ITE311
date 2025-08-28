<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Quiz for HTML Basics lesson
            [
                'lesson_id' => 1,
                'title' => 'HTML Fundamentals Quiz',
                'description' => 'Test your knowledge of HTML basics',
                'question' => 'What does HTML stand for?',
                'question_type' => 'multiple_choice',
                'options' => json_encode([
                    'Hyper Text Markup Language',
                    'High Tech Modern Language',
                    'Home Tool Markup Language',
                    'Hyperlink and Text Markup Language'
                ]),
                'correct_answer' => 'Hyper Text Markup Language',
                'points' => 5,
                'time_limit' => 60,
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'lesson_id' => 1,
                'title' => 'HTML Tags Quiz',
                'description' => 'Identify common HTML tags',
                'question' => 'Which HTML tag is used to define a paragraph?',
                'question_type' => 'multiple_choice',
                'options' => json_encode([
                    '<p>',
                    '<paragraph>',
                    '<text>',
                    '<para>'
                ]),
                'correct_answer' => '<p>',
                'points' => 3,
                'time_limit' => 45,
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Quiz for CSS Styling lesson
            [
                'lesson_id' => 2,
                'title' => 'CSS Properties Quiz',
                'description' => 'Test your CSS knowledge',
                'question' => 'Which CSS property is used to change the text color?',
                'question_type' => 'multiple_choice',
                'options' => json_encode([
                    'text-color',
                    'color',
                    'font-color',
                    'foreground-color'
                ]),
                'correct_answer' => 'color',
                'points' => 4,
                'time_limit' => 60,
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Quiz for JavaScript Fundamentals lesson
            [
                'lesson_id' => 3,
                'title' => 'JavaScript Variables Quiz',
                'description' => 'Understanding JavaScript variables',
                'question' => 'Which keyword is used to declare a variable in JavaScript?',
                'question_type' => 'multiple_choice',
                'options' => json_encode([
                    'var',
                    'let',
                    'const',
                    'All of the above'
                ]),
                'correct_answer' => 'All of the above',
                'points' => 5,
                'time_limit' => 60,
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Quiz for PHP OOP Concepts lesson
            [
                'lesson_id' => 4,
                'title' => 'PHP Classes Quiz',
                'description' => 'Test your understanding of PHP classes',
                'question' => 'What is a class in PHP?',
                'question_type' => 'multiple_choice',
                'options' => json_encode([
                    'A function',
                    'A blueprint for creating objects',
                    'A variable',
                    'A constant'
                ]),
                'correct_answer' => 'A blueprint for creating objects',
                'points' => 5,
                'time_limit' => 60,
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Quiz for Database Normalization lesson
            [
                'lesson_id' => 7,
                'title' => 'Normalization Quiz',
                'description' => 'Test your knowledge of database normalization',
                'question' => 'What does 1NF (First Normal Form) ensure?',
                'question_type' => 'multiple_choice',
                'options' => json_encode([
                    'No duplicate rows',
                    'No partial dependencies',
                    'No transitive dependencies',
                    'No repeating groups'
                ]),
                'correct_answer' => 'No repeating groups',
                'points' => 5,
                'time_limit' => 60,
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('quizzes')->insertBatch($data);
    }
}
