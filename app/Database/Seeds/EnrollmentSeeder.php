<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Student 1 enrollments
            [
                'student_id' => 4, // student1
                'course_id' => 1, // Introduction to Web Development
                'enrollment_date' => date('Y-m-d H:i:s', strtotime('-30 days')),
                'completion_date' => null,
                'progress' => 75,
                'status' => 'in_progress',
                'grade' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'student_id' => 4, // student1
                'course_id' => 2, // Advanced PHP Programming
                'enrollment_date' => date('Y-m-d H:i:s', strtotime('-15 days')),
                'completion_date' => null,
                'progress' => 25,
                'status' => 'in_progress',
                'grade' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Student 2 enrollments
            [
                'student_id' => 5, // student2
                'course_id' => 1, // Introduction to Web Development
                'enrollment_date' => date('Y-m-d H:i:s', strtotime('-25 days')),
                'completion_date' => date('Y-m-d H:i:s', strtotime('-5 days')),
                'progress' => 100,
                'status' => 'completed',
                'grade' => 92.50,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'student_id' => 5, // student2
                'course_id' => 3, // Database Design Fundamentals
                'enrollment_date' => date('Y-m-d H:i:s', strtotime('-10 days')),
                'completion_date' => null,
                'progress' => 60,
                'status' => 'in_progress',
                'grade' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Student 3 enrollments
            [
                'student_id' => 6, // student3
                'course_id' => 4, // UI/UX Design Principles
                'enrollment_date' => date('Y-m-d H:i:s', strtotime('-20 days')),
                'completion_date' => null,
                'progress' => 40,
                'status' => 'in_progress',
                'grade' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('enrollments')->insertBatch($data);
    }
}
