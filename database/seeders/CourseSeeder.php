<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Course::create([
            'course_code' => "CAAC-AFC-2026-00001",
            'course_name' => "Agrawood Farming Course (AFC)",
            'course_description' => "Courese Description Dummy Data",
            'course_amount' => 120.00,
            'is_mandatory' => true,
            'course_status' => "Draft",
            'course_version' => "1.0.0"
        ]);
    }
}
