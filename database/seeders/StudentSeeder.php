<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run()
    {
        $students = [
            ['name' => 'Jamie Torres', 'email' => 'jamie.torres@example.test', 'department' => 'Computer Science'],
            ['name' => 'Morgan Chen', 'email' => 'morgan.chen@example.test', 'department' => 'Physics'],
            ['name' => 'Taylor Brooks', 'email' => 'taylor.brooks@example.test', 'department' => 'Mathematics'],
            ['name' => 'Alex Rivera', 'email' => 'alex.rivera@example.test', 'department' => 'Engineering'],
            ['name' => 'Jordan Patel', 'email' => 'jordan.patel@example.test', 'department' => 'Biology'],
            ['name' => 'Casey Wilson', 'email' => 'casey.wilson@example.test', 'department' => 'Computer Science'],
            ['name' => 'Sam Lee', 'email' => 'sam.lee@example.test', 'department' => 'Business'],
            ['name' => 'Riley Davis', 'email' => 'riley.davis@example.test', 'department' => 'Physics'],
            ['name' => 'Avery Martin', 'email' => 'avery.martin@example.test', 'department' => 'Engineering'],
            ['name' => 'Quinn Garcia', 'email' => 'quinn.garcia@example.test', 'department' => 'Mathematics'],
        ];

        foreach ($students as $student) {
            Student::firstOrCreate(['email' => $student['email']], $student);
        }
    }
}
