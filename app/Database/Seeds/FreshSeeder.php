<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FreshSeeder extends Seeder
{
    public function run()
    {
        // Clear existing data first to avoid conflicts
        $this->db->table('submissions')->truncate();
        $this->db->table('enrollments')->truncate();
        $this->db->table('quizzes')->truncate();
        $this->db->table('lessons')->truncate();
        $this->db->table('courses')->truncate();
        $this->db->table('users')->truncate();
        
        echo "Cleared existing data.\n";
        
        // Now run all seeders in order
        $this->call('UserSeeder');
        $this->call('CourseSeeder');
        $this->call('LessonSeeder');
        $this->call('QuizSeeder');
        $this->call('EnrollmentSeeder');
        $this->call('SubmissionSeeder');
        
        echo "All seeders completed successfully!\n";
    }
}
