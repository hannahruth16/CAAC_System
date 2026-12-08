<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Course;
use App\Models\UserCourse;
use App\Models\Registration;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Mail\MandatoryTrainingCompletedMail;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\AssessmentAttempt;

class MandatoryTrainingCompletionService
{
    public function check(User $user): void
    {
        $user->refresh();

        $requiredCourses = Course::where('is_mandatory', true)
            ->where('course_status', 'Publish')
            ->pluck('course_id');

        if ($requiredCourses->isEmpty()) {
            Log::warning('No published mandatory courses found.');
            return;
        }

        // Retrieve completed mandatory courses from user_courses.
        $completedCourses = UserCourse::with('course')
            ->where('user_id', $user->user_id)
            ->whereIn('course_id', $requiredCourses)
            ->where('enrollment_status', 'completed')
            ->get();

        $completedCourseIds = $completedCourses
            ->pluck('course_id')
            ->unique();

        $courseNames = $completedCourses->map(function ($userCourse) {
            return $userCourse->course->course_name ?? 'Unknown Course';
        });

        Log::info('Mandatory training completion check.', [
            'user_id' => $user->user_id,
            'required_courses' => $requiredCourses->toArray(),
            'completed_courses' => $completedCourseIds->toArray(),
            'required_count' => $requiredCourses->count(),
            'completed_count' => $completedCourseIds->count(),
        ]);

        // Check if all mandatory courses are completed.
        if ($completedCourseIds->count() !== $requiredCourses->count()) {
            return;
        }

        // Get the latest completion date from user_courses.updated_at.
        $completionDate = $completedCourses->max('updated_at');

        // Record mandatory training completion.
        if (!$user->mandatory_training_completed_at) {

            $user->mandatory_training_completed_at = $completionDate
                ? \Carbon\Carbon::parse($completionDate)->timezone('Asia/Manila')
                : now('Asia/Manila');

            $user->save();

            Log::info('Mandatory training completion timestamp updated.', [
                'user_id' => $user->user_id,
                'completion_date' => $user->mandatory_training_completed_at,
            ]);
        }

        // Prevent duplicate completion emails.
        if ($user->mandatory_training_email_sent_at) {

            Log::info('Completion email already sent.', [
                'user_id' => $user->user_id,
            ]);

            return;
        }

        try {

            // Retrieve applicant registration.
            $registration = Registration::where(
                'user_id',
                $user->user_id
            )->first();

            // Retrieve the latest passed assessment for each mandatory course.
            // This is ONLY for retrieving email scores, not validating course completion.
            $assessmentResults = AssessmentAttempt::with('assessment')
                ->where('user_id', $user->user_id)
                ->where('status', 'Submitted')
                ->where('result', 'Passed')
                ->whereHas('assessment', function ($query) use ($requiredCourses) {
                    $query->whereIn('course_id', $requiredCourses);
                })
                ->get()
                ->groupBy(function ($attempt) {
                    return $attempt->assessment->course_id;
                })
                ->map(function ($attempts) {
                    return $attempts->sortByDesc('submitted_at')->first();
                })
                ->values();

            // Retrieve available assessment scores.
            // Do not block certificate generation if an assessment result is missing.
            $earnedPoints = $assessmentResults->sum('earned_points');
            $totalPoints = $assessmentResults->sum('total_points');

            Log::info('Mandatory training assessment scores retrieved.', [
                'user_id' => $user->user_id,
                'earned_points' => $earnedPoints,
                'total_points' => $totalPoints,
                'available_assessments' => $assessmentResults->count(),
            ]);

            if (!$registration) {

                Log::warning('Registration not found. Completion email not sent.', [
                    'user_id' => $user->user_id,
                ]);

                return;
            }

            Log::info('Mandatory training completion records retrieved.', [
                'user_id' => $user->user_id,
                'completed_courses' => $completedCourseIds->toArray(),
                'completion_date' => $completionDate,
            ]);

            // Get applicant's complete name.
            $applicantName = trim(
                $registration->first_name . ' ' .
                ($registration->middle_name ?? '') . ' ' .
                $registration->family_name . ' ' .
                ($registration->suffix ?? '')
            );

            // Get training completion date.
            $completionDate = $user->mandatory_training_completed_at;

            // Define the two individual training certificates.
            $certificateCourses = [
                [
                    'code' => 'AFC',
                    'name' => 'Agarwood Farming Course',
                ],
                [
                    'code' => 'PMES',
                    'name' => 'Pre-Membership Education Seminar',
                ],
            ];

            // Store generated certificates for email attachments.
            $certificates = [];

            foreach ($certificateCourses as $course) {

                // Generate individual certificate number.
                $certificateNumber = 'CAAC-' . $course['code'] . '-' .
                    str_pad(
                        $registration->registration_id,
                        6,
                        '0',
                        STR_PAD_LEFT
                    );

                // Generate individual certificate PDF.
                $pdf = Pdf::loadView(
                    'emails.certificates.training-completion',
                    [
                        'applicant_name' => $applicantName,
                        'course_name' => $course['name'],
                        'completion_date' => $completionDate,
                        'certificate_number' => $certificateNumber,
                        'secretary_name' => 'CAAC Cooperative Secretary',
                        'chairperson_name' => 'CAAC Cooperative Chairperson',
                    ]
                )->setPaper('a4', 'landscape');

                // Define individual certificate filename.
                $fileName = 'CAAC-' . $course['code'] .
                    '-Certificate-' .
                    $registration->registration_id . '.pdf';

                // Generate PDF contents.
                $pdfContent = $pdf->output();

                // Save certificate to public storage.
                Storage::disk('public')->put(
                    'certificates/' . $fileName,
                    $pdfContent
                );

                // Add certificate to email attachments.
                $certificates[] = [
                    'content' => $pdfContent,
                    'filename' => $fileName,
                ];

                Log::info('Training certificate generated.', [
                    'user_id' => $user->user_id,
                    'course' => $course['name'],
                    'certificate_number' => $certificateNumber,
                    'filename' => $fileName,
                ]);
            }

            // Send one email with both certificates attached.
            Mail::to($registration->email)->send(
                new MandatoryTrainingCompletedMail(
                    $registration,
                    $user,
                    $earnedPoints,
                    $totalPoints,
                    $certificates,
                    $courseNames
                )
            );

            // Update email sent timestamp only after successful sending.
            $user->mandatory_training_email_sent_at = now('Asia/Manila');
            $user->save();

            Log::info('Mandatory training completion email sent with both certificates.', [
                'user_id' => $user->user_id,
                'email' => $registration->email,
                'certificates' => array_column($certificates, 'filename'),
            ]);

        } catch (\Throwable $e) {

            Log::error('Mandatory training completion email failed.', [
                'user_id' => $user->user_id,
                'email' => $registration->email ?? $user->email,
                'error' => $e->getMessage(),
            ]);

        }
    }
}