<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SubmissionSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Student 1 submissions
            [
                'student_id' => 4, // student1
                'quiz_id' => 1, // HTML Fundamentals Quiz
                'answer' => 'Hyper Text Markup Language',
                'is_correct' => true,
                'score' => 5.00,
                'time_taken' => 25,
                'submitted_at' => date('Y-m-d H:i:s', strtotime('-20 days')),
                'graded_at' => date('Y-m-d H:i:s', strtotime('-20 days')),
                'feedback' => 'Excellent! You got the correct answer.',
                'status' => 'graded',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'student_id' => 4, // student1
                'quiz_id' => 2, // HTML Tags Quiz
                'answer' => '<p>',
                'is_correct' => true,
                'score' => 3.00,
                'time_taken' => 15,
                'submitted_at' => date('Y-m-d H:i:s', strtotime('-18 days')),
                'graded_at' => date('Y-m-d H:i:s', strtotime('-18 days')),
                'feedback' => 'Great job! That\'s the correct HTML tag.',
                'status' => 'graded',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'student_id' => 4, // student1
                'quiz_id' => 3, // CSS Properties Quiz
                'answer' => 'color',
                'is_correct' => true,
                'score' => 4.00,
                'time_taken' => 30,
                'submitted_at' => date('Y-m-d H:i:s', strtotime('-15 days')),
                'graded_at' => date('Y-m-d H:i:s', strtotime('-15 days')),
                'feedback' => 'Perfect! You know your CSS properties.',
                'status' => 'graded',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Student 2 submissions
            [
                'student_id' => 5, // student2
                'quiz_id' => 1, // HTML Fundamentals Quiz
                'answer' => 'Hyper Text Markup Language',
                'is_correct' => true,
                'score' => 5.00,
                'time_taken' => 20,
                'submitted_at' => date('Y-m-d H:i:s', strtotime('-22 days')),
                'graded_at' => date('Y-m-d H:i:s', strtotime('-22 days')),
                'feedback' => 'Excellent work!',
                'status' => 'graded',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'student_id' => 5, // student2
                'quiz_id' => 2, // HTML Tags Quiz
                'answer' => '<p>',
                'is_correct' => true,
                'score' => 3.00,
                'time_taken' => 12,
                'submitted_at' => date('Y-m-d H:i:s', strtotime('-20 days')),
                'graded_at' => date('Y-m-d H:i:s', strtotime('-20 days')),
                'feedback' => 'Well done!',
                'status' => 'graded',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'student_id' => 5, // student2
                'quiz_id' => 3, // CSS Properties Quiz
                'answer' => 'color',
                'is_correct' => true,
                'score' => 4.00,
                'time_taken' => 25,
                'submitted_at' => date('Y-m-d H:i:s', strtotime('-18 days')),
                'graded_at' => date('Y-m-d H:i:s', strtotime('-18 days')),
                'feedback' => 'Great job!',
                'status' => 'graded',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'student_id' => 5, // student2
                'quiz_id' => 4, // JavaScript Variables Quiz
                'answer' => 'All of the above',
                'is_correct' => true,
                'score' => 5.00,
                'time_taken' => 35,
                'submitted_at' => date('Y-m-d H:i:s', strtotime('-12 days')),
                'graded_at' => date('Y-m-d H:i:s', strtotime('-12 days')),
                'feedback' => 'Excellent understanding of JavaScript variables!',
                'status' => 'graded',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Student 3 submissions
            [
                'student_id' => 6, // student3
                'quiz_id' => 7, // Normalization Quiz
                'answer' => 'No repeating groups',
                'is_correct' => true,
                'score' => 5.00,
                'time_taken' => 40,
                'submitted_at' => date('Y-m-d H:i:s', strtotime('-8 days')),
                'graded_at' => date('Y-m-d H:i:s', strtotime('-8 days')),
                'feedback' => 'Great understanding of database normalization!',
                'status' => 'graded',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('submissions')->insertBatch($data);
    }
}
