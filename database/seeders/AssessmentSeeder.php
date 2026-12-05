<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\Course;
use Illuminate\Database\Seeder;

class AssessmentSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::first();

        if (!$course) {
            $this->command->warn(
                'No courses found. Please seed courses first.'
            );

            return;
        }

        $assessments = [
            [
                'assessment_code' => 'ASM-001',
                'assessment_title' => 'Introduction to the Course',
                'description' => 'A basic assessment covering the introductory topics of the course.',
                'assessment_type' => 'multiple_choice',
                'status' => 'Published',
                'passing_score' => 75.00,
            ],
            [
                'assessment_code' => 'ASM-002',
                'assessment_title' => 'Fundamentals Assessment',
                'description' => 'An assessment covering the fundamental concepts and principles of the course.',
                'assessment_type' => 'multiple_choice',
                'status' => 'Draft',
                'passing_score' => 80.00,
            ],
            [
                'assessment_code' => 'ASM-003',
                'assessment_title' => 'Final Course Assessment',
                'description' => 'A comprehensive assessment covering all major course topics.',
                'assessment_type' => 'multiple_choice',
                'status' => 'Draft',
                'passing_score' => 85.00,
            ],
        ];

        foreach ($assessments as $data) {
            Assessment::updateOrCreate(
                [
                    'assessment_code' => $data['assessment_code'],
                ],
                array_merge($data, [
                    'course_id' => $course->course_id,
                    'created_by' => null,
                    'updated_by' => null,
                ])
            );
        }

        $this->command->info(
            'Assessment seeder executed successfully.'
        );
    }
}
