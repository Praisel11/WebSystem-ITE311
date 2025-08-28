# LMS Database Setup Guide

This guide will help you set up the Learning Management System (LMS) database using CodeIgniter 4 migrations and seeders.

## Prerequisites

- XAMPP installed and running
- PHP 7.4 or higher
- MySQL 5.7 or higher
- CodeIgniter 4 project

## Step 1: Create Database

1. Open phpMyAdmin in your browser: `http://localhost/phpmyadmin`
2. Click "New" to create a new database
3. Enter database name: `lms_lastname` (replace "lastname" with your actual lastname)
4. Click "Create"
5. **Do NOT create any tables manually** - migrations will handle this

## Step 2: Configure Database Connection

The database configuration has been updated in `app/Config/Database.php`:

```php
'hostname' => 'localhost',
'username' => 'root',
'password' => '', // Update if you have set a password
'database' => 'lms_lastname', // Update with your actual lastname
'DBDriver' => 'MySQLi',
```

**Important**: Update the `database` field with your actual lastname (e.g., `lms_smith` if your lastname is Smith).

## Step 3: Verify Migration Configuration

Migrations are already enabled in `app/Config/Migrations.php`:

```php
public bool $enabled = true;
public string $timestampFormat = 'Y-m-d-His_';
```

## Step 4: Run Migrations

Open your terminal/command prompt and navigate to your project directory:

```bash
cd /path/to/your/project
```

Run the migrations to create all tables:

```bash
php spark migrate
```

This will create the following tables:
- `users` - Student, instructor, and admin information
- `courses` - Course details
- `enrollments` - Student enrollment in courses
- `lessons` - Lesson content linked to courses
- `quizzes` - Quiz questions linked to lessons
- `submissions` - Quiz submissions and results

## Step 5: Seed Sample Data

Run the main seeder to populate the database with sample data:

```bash
php spark db:seed MainSeeder
```

This will create:
- **Users**: 1 admin, 2 instructors, 3 students
- **Courses**: 4 sample courses (Web Development, PHP, Database, UI/UX)
- **Lessons**: 9 sample lessons across the courses
- **Quizzes**: 6 sample quiz questions
- **Enrollments**: Sample student enrollments
- **Submissions**: Sample quiz submissions with grades

## Step 6: Verify Setup

1. Check phpMyAdmin to confirm all tables were created
2. Verify sample data exists in each table
3. Test the database connection in your application

## Sample User Credentials

After seeding, you can use these credentials to test:

### Admin
- Username: `admin`
- Password: `admin123`
- Email: `admin@lms.com`

### Instructors
- Username: `instructor1` / Password: `instructor123`
- Username: `instructor2` / Password: `instructor123`

### Students
- Username: `student1` / Password: `student123`
- Username: `student2` / Password: `student123`
- Username: `student3` / Password: `student123`

## Database Schema Overview

### Users Table
- Stores student, instructor, and admin information
- Roles: student, instructor, admin
- Status: active, inactive, suspended

### Courses Table
- Contains course details and metadata
- Linked to instructors via instructor_id
- Categories: Programming, Database, Design, etc.
- Levels: beginner, intermediate, advanced

### Enrollments Table
- Manages student enrollment in courses
- Tracks progress and completion status
- Stores final grades

### Lessons Table
- Stores lesson content and metadata
- Ordered by lesson_order within each course
- Supports video URLs and attachments

### Quizzes Table
- Contains quiz questions linked to lessons
- Question types: multiple_choice, true_false, short_answer, essay
- Supports time limits and scoring

### Submissions Table
- Stores quiz submissions and results
- Tracks time taken and grading feedback
- Status: submitted, graded, late

## Troubleshooting

### Common Issues

1. **Migration fails**: Check database connection settings
2. **Seeder fails**: Ensure migrations ran successfully first
3. **Permission errors**: Verify database user has CREATE privileges
4. **Foreign key errors**: Run seeders in the correct order

### Reset Database

To start over, you can:

1. Drop all tables: `php spark migrate:rollback`
2. Or drop the entire database and recreate it
3. Run migrations again: `php spark migrate`
4. Run seeders again: `php spark db:seed MainSeeder`

## Next Steps

After setting up the database:

1. Create your application controllers and models
2. Implement user authentication and authorization
3. Build course management features
4. Add quiz functionality
5. Create student dashboard and progress tracking

## Support

If you encounter any issues:
1. Check the CodeIgniter 4 documentation
2. Verify your XAMPP configuration
3. Check MySQL error logs
4. Ensure all file permissions are correct

---

**Note**: Remember to update the database name in `app/Config/Database.php` with your actual lastname before running migrations.
