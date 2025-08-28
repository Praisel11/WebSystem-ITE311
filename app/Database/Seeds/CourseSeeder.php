<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'title' => 'Introduction to Web Development',
                'description' => 'Learn the basics of HTML, CSS, and JavaScript to create modern websites.',
                'instructor_id' => 2, // instructor1
                'category' => 'Programming',
                'level' => 'beginner',
                'duration' => 480, // 8 hours
                'price' => 49.99,
                'status' => 'published',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Advanced PHP Programming',
                'description' => 'Master PHP programming with advanced concepts, frameworks, and best practices.',
                'instructor_id' => 2, // instructor1
                'category' => 'Programming',
                'level' => 'advanced',
                'duration' => 720, // 12 hours
                'price' => 79.99,
                'status' => 'published',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Database Design Fundamentals',
                'description' => 'Learn database design principles, normalization, and SQL optimization.',
                'instructor_id' => 3, // instructor2
                'category' => 'Database',
                'level' => 'intermediate',
                'duration' => 600, // 10 hours
                'price' => 69.99,
                'status' => 'published',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'UI/UX Design Principles',
                'description' => 'Master the fundamentals of user interface and user experience design.',
                'instructor_id' => 3, // instructor2
                'category' => 'Design',
                'level' => 'beginner',
                'duration' => 540, // 9 hours
                'price' => 59.99,
                'status' => 'published',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('courses')->insertBatch($data);
    }
}
