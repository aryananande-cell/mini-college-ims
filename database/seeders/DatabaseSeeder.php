<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $student = User::create([
            'name' => 'Test Student',
            'email' => 'student@test.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'roll_number' => 'CS2023001',
            'branch' => 'Computer Science',
            'year' => '3rd Year',
            'email_verified_at' => now(),
        ]);

        $faculty = User::create([
            'name' => 'Test Faculty',
            'email' => 'faculty@test.com',
            'password' => Hash::make('password'),
            'role' => 'faculty',
            'email_verified_at' => now(),
        ]);

        // A second student, useful for demoing the faculty search/filter feature
        $student2 = User::create([
            'name' => 'Aditi Rao',
            'email' => 'aditi@test.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'roll_number' => 'CS2023002',
            'branch' => 'Computer Science',
            'year' => '3rd Year',
            'email_verified_at' => now(),
        ]);

        // Sample achievements so the demo video has data to show immediately
        Achievement::create([
            'user_id' => $student->id,
            'title' => 'AWS Cloud Practitioner Certification',
            'category' => 'Certificate',
            'description' => 'Completed the AWS Cloud Practitioner certification covering core AWS services.',
            'status' => 'Approved',
            'remark' => 'Great initiative, well documented.',
            'reviewed_by' => $faculty->id,
            'reviewed_at' => now()->subDays(2),
        ]);

        Achievement::create([
            'user_id' => $student->id,
            'title' => 'Smart India Hackathon',
            'category' => 'Competition',
            'description' => 'Reached the finals of Smart India Hackathon 2026.',
            'status' => 'Pending',
        ]);

        Achievement::create([
            'user_id' => $student2->id,
            'title' => 'Summer Internship at TechCorp',
            'category' => 'Internship',
            'description' => 'Two-month backend development internship.',
            'status' => 'Pending',
        ]);
    }
}
