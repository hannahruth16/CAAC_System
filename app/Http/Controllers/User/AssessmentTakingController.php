<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\UserCourse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\AssessmentAnswer;
use App\Models\AssessmentQuestion;
use Illuminate\Validation\ValidationException;

class AssessmentTakingController extends Controller
{

    // Display Available Assessments
    public function index($courseId)
    {
        $userCourse = UserCourse::with([
            'course',
            'latestSchedule',
            'latestPayment',
        ])
        ->where('user_id', Auth::id())
        ->where('course_id', $courseId)
        ->firstOrFail();

        // Check if assessment is enabled.
        abort_unless(
            $userCourse->latestSchedule?->assessment_enabled,
            403,
            'The assessment is not yet available.'
        );

        // Check payment for paid courses.
        $courseAmount = (float) ($userCourse->course?->course_amount ?? 0);

        if ($courseAmount > 0) {
            abort_unless(
                $userCourse->latestPayment?->payment_status === 'verified',
                403,
                'Your course payment must be verified before taking the assessment.'
            );
        }

        // Retrieve published assessments.
        $assessments = Assessment::with('questions')
            ->where('course_id', $courseId)
            ->where('status', 'Published')
            ->get();

        // Retrieve latest attempt for each assessment.
        $assessments->each(function ($assessment) {
            $assessment->latestAttempt = AssessmentAttempt::where(
                'user_id',
                Auth::id()
            )
            ->where('assessment_id', $assessment->assessment_id)
            ->orderByDesc('attempt_id')
            ->first();
        });

        return view('admin.assessments.index', compact(
            'userCourse',
            'assessments'
        ));
    }

    // Start an Assessment
    public function start($assessmentId)
    {
        $assessment = Assessment::with('questions')
            ->where('assessment_id', $assessmentId)
            ->where('status', 'Published')
            ->firstOrFail();

        // Verify the member's course eligibility.
        $userCourse = $this->getEligibleUserCourse($assessment);

        // Do not create another attempt if one is already in progress.
        $existingAttempt = AssessmentAttempt::where(
            'assessment_id',
            $assessment->assessment_id
        )
        ->where('user_id', Auth::id())
        ->where('status', 'In Progress')
        ->latest('attempt_id')
        ->first();

        if ($existingAttempt) {
            return redirect()->route(
                'user.assessments.take',
                $existingAttempt->attempt_id
            );
        }

        $questions = $assessment->questions;

        if ($questions->isEmpty()) {
            return back()->with(
                'error',
                'This assessment does not have any questions yet.'
            );
        }

        // Determine the next attempt number.
        $attemptNumber = AssessmentAttempt::where(
            'assessment_id',
            $assessment->assessment_id
        )
        ->where('user_id', Auth::id())
        ->count() + 1;

        // Calculate the total available points.
        $totalPoints = $questions->sum('points');

        $attempt = DB::transaction(function () use (
            $assessment,
            $attemptNumber,
            $questions,
            $totalPoints
        ) {
            return AssessmentAttempt::create([
                'assessment_id' => $assessment->assessment_id,
                'user_id' => Auth::id(),
                'attempt_number' => $attemptNumber,
                'total_questions' => $questions->count(),
                'total_points' => $totalPoints,
                'earned_points' => 0,
                'score_percentage' => 0,
                'result' => null,
                'status' => 'In Progress',
                'started_at' => now(),
            ]);
        });

        return redirect()->route(
            'user.assessments.take',
            $attempt->attempt_id
        );
    }

    // Display Assessment Questions
    public function take($attemptId)
    {
        $attempt = AssessmentAttempt::with([
            'assessment.questions.choices',
        ])
        ->where('attempt_id', $attemptId)
        ->where('user_id', Auth::id())
        ->firstOrFail();

        // Prevent reopening an already submitted assessment.
        abort_if(
            $attempt->status === 'Submitted',
            403,
            'This assessment attempt has already been submitted.'
        );

        // Verify that the member remains eligible.
        $this->getEligibleUserCourse($attempt->assessment);

        // Prepare questions and choices without exposing correct answers.
        $questions = $attempt->assessment->questions->map(function ($question) {
            return [
                'question_id' => $question->question_id,
                'question_text' => $question->question_text,
                'question_type' => $question->question_type,
                'points' => $question->points,

                'choices' => $question->choices->map(function ($choice) {
                    return [
                        'choice_id' => $choice->choice_id,
                        'choice_text' => $choice->choice_text,
                    ];
                }),
            ];
        });

        // Calculate actual total questions and maximum points.
        $totalQuestions = $questions->count();

        $totalPoints = $questions->sum(function ($question) {
            return (float) $question['points'];
        });

        return view('admin.assessments.take', compact(
            'attempt',
            'questions',
            'totalQuestions',
            'totalPoints'
        ));
    }


    //Check Member's Assessment Eligibility
    private function getEligibleUserCourse(Assessment $assessment): UserCourse
    {
        $userCourse = UserCourse::with([
            'course',
            'latestSchedule',
            'latestPayment',
        ])
        ->where('user_id', Auth::id())
        ->where('course_id', $assessment->course_id)
        ->firstOrFail();

        // Check schedule availability.
        abort_unless(
            $userCourse->latestSchedule?->assessment_enabled,
            403,
            'The assessment is not yet available.'
        );

        // Check payment if the course is paid.
        $courseAmount = (float) ($userCourse->course?->course_amount ?? 0);

        if ($courseAmount > 0) {
            abort_unless(
                $userCourse->latestPayment?->payment_status === 'verified',
                403,
                'Your course payment must be verified before taking the assessment.'
            );
        }

        return $userCourse;
    }

    //Submit Assessment and Calculate Result
    public function submit(Request $request, $attemptId)
    {
        $validated = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['required', 'integer'],
        ]);

        $attempt = AssessmentAttempt::where('attempt_id', $attemptId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Confirm that the assessment is still available to this member.
        $this->getEligibleUserCourse($attempt->assessment);

        DB::transaction(function () use ($attemptId, $validated) {

            // Lock the attempt to prevent duplicate submissions.
            $attempt = AssessmentAttempt::with('assessment')
                ->where('attempt_id', $attemptId)
                ->lockForUpdate()
                ->firstOrFail();

            // Prevent submitting an already completed attempt.
            if ($attempt->status === 'Submitted') {
                abort(403, 'This assessment has already been submitted.');
            }

            $assessment = $attempt->assessment;

            // Retrieve the questions and their choices from the database.
            $questions = AssessmentQuestion::with('choices')
                ->where('assessment_id', $assessment->assessment_id)
                ->orderBy('order_number')
                ->get();

            if ($questions->isEmpty()) {
                throw ValidationException::withMessages([
                    'answers' => 'This assessment has no available questions.',
                ]);
            }

            // Require an answer for every question.
            $submittedAnswers = $validated['answers'];
            $expectedQuestionIds = $questions->pluck('question_id')
                ->map(fn ($id) => (string) $id)
                ->sort()
                ->values()
                ->all();

            $submittedQuestionIds = collect(array_keys($submittedAnswers))
                ->map(fn ($id) => (string) $id)
                ->sort()
                ->values()
                ->all();

            if ($expectedQuestionIds !== $submittedQuestionIds) {
                throw ValidationException::withMessages([
                    'answers' => 'Please answer all questions before submitting.',
                ]);
            }

            $earnedPoints = 0;
            $totalPoints = 0;

            foreach ($questions as $question) {

                $selectedChoiceId = $submittedAnswers[$question->question_id];

                // Make sure the selected choice belongs to this question.
                $selectedChoice = $question->choices->firstWhere(
                    'choice_id',
                    (int) $selectedChoiceId
                );

                if (!$selectedChoice) {
                    throw ValidationException::withMessages([
                        'answers' => 'One or more selected answers are invalid. Please review your answers.',
                    ]);
                }

                $questionPoints = (float) $question->points;
                $isCorrect = (bool) $selectedChoice->is_correct;

                $pointsEarned = $isCorrect ? $questionPoints : 0;

                $totalPoints += $questionPoints;
                $earnedPoints += $pointsEarned;

                // Save the member's answer.
                AssessmentAnswer::create([
                    'attempt_id' => $attempt->attempt_id,
                    'question_id' => $question->question_id,
                    'choice_id' => $selectedChoice->choice_id,
                    'is_correct' => $isCorrect,
                    'points_earned' => $pointsEarned,
                ]);
            }

            // Calculate the final percentage.
            $scorePercentage = $totalPoints > 0
                ? ($earnedPoints / $totalPoints) * 100
                : 0;

            // Determine whether the member passed or failed.
            $result = $scorePercentage >= (float) $assessment->passing_score
                ? 'Passed'
                : 'Failed';

            // Save the final assessment result.
            $attempt->update([
                'total_questions' => $questions->count(),
                'total_points' => $totalPoints,
                'earned_points' => $earnedPoints,
                'score_percentage' => round($scorePercentage, 2),
                'result' => $result,
                'status' => 'Submitted',
                'submitted_at' => now(),
            ]);
        });

        return redirect()->route(
            'user.assessments.result',
            $attemptId
        )->with('success', 'Your assessment has been submitted successfully.');
    }

    //Display Assessment Result
    public function result($attemptId)
    {
        $attempt = AssessmentAttempt::with([
            'assessment',
            'answers.question',
            'answers.choice',
        ])
        ->where('attempt_id', $attemptId)
        ->where('user_id', Auth::id())
        ->where('status', 'Submitted')
        ->firstOrFail();

        return view('admin.assessments.result', compact('attempt'));
    }

    // Display Member Assessment History
    public function history($courseId)
    {
        // Verify that the member is enrolled in this course.
        $userCourse = UserCourse::with('course')
            ->where('user_id', Auth::id())
            ->where('course_id', $courseId)
            ->firstOrFail();

        // Retrieve all submitted attempts belonging to this member
        // for assessments under the selected course.
        $attempts = AssessmentAttempt::with('assessment')
            ->where('user_id', Auth::id())
            ->where('status', 'Submitted')
            ->whereHas('assessment', function ($query) use ($courseId) {
                $query->where('course_id', $courseId);
            })
            ->orderByDesc('submitted_at')
            ->get();

        // Summary counts.
        $totalAttempts = $attempts->count();

        $passedAttempts = $attempts->where('result', 'Passed')->count();

        $failedAttempts = $attempts->where('result', 'Failed')->count();

        return view('admin.assessments.history', compact(
            'userCourse',
            'attempts',
            'totalAttempts',
            'passedAttempts',
            'failedAttempts'
        ));
    }

}