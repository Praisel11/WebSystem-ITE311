<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {
        // Skip UserSeeder since it's already been seeded
        // $this->call('UserSeeder');
        
        // Run remaining seeders in order (due to foreign key dependencies)
        $this->call('CourseSeeder');
        $this->call('LessonSeeder');
        $this->call('QuizSeeder');
        $this->call('EnrollmentSeeder');
        $this->call('SubmissionSeeder');
        
        echo "All seeders completed successfully!\n";
    }
}
