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
use App\Models\AssessmentAttemptQuestion;
use App\Http\Controllers\Admin\MandatoryTrainingCompletionService;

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
        $assessment = Assessment::where('assessment_id', $assessmentId)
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

        // Count available questions.
        $availableQuestions = $assessment->questions()->count();

        if ($availableQuestions === 0) {
            return back()->with(
                'error',
                'This assessment does not have any questions yet.'
            );
        }

        // Validate the configured question limit.
        if (
            !$assessment->question_limit ||
            $assessment->question_limit < 1
        ) {
            return back()->with(
                'error',
                'The question limit for this assessment has not been configured.'
            );
        }

        if ($assessment->question_limit > $availableQuestions) {
            return back()->with(
                'error',
                'The configured question limit exceeds the available questions.'
            );
        }

        // Create a new assessment attempt.
        $attempt = DB::transaction(function () use ($assessment) {

            $attemptNumber = AssessmentAttempt::where(
                'assessment_id',
                $assessment->assessment_id
            )
            ->where('user_id', Auth::id())
            ->count() + 1;

            return AssessmentAttempt::create([
                'assessment_id' => $assessment->assessment_id,
                'user_id' => Auth::id(),
                'attempt_number' => $attemptNumber,

                // Based on the configured question limit.
                'total_questions' => $assessment->question_limit,

                // Will be updated once randomized questions are selected.
                'total_points' => 0,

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
        $attempt = AssessmentAttempt::with('assessment')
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

        $assessment = $attempt->assessment;

        // Get the configured question limit saved in this attempt.
        $questionLimit = (int) $attempt->total_questions;

        abort_if(
            $questionLimit < 1,
            403,
            'This assessment attempt has an invalid question limit.'
        );

        // Generate and save randomized questions only once per attempt.
        DB::transaction(function () use (
            $attempt,
            $assessment,
            $questionLimit
        ) {

            // Lock the attempt to prevent simultaneous question assignment.
            $lockedAttempt = AssessmentAttempt::where(
                'attempt_id',
                $attempt->attempt_id
            )->lockForUpdate()->firstOrFail();

            // Check whether questions have already been assigned.
            $existingSelections = $lockedAttempt
                ->selectedQuestions()
                ->count();

            // Reuse the saved questions when resuming an attempt.
            if ($existingSelections > 0) {

                abort_if(
                    $existingSelections !== $questionLimit,
                    403,
                    'The assigned questions for this attempt are incomplete. Please contact the administrator.'
                );

                return;
            }

            // Get question IDs previously encountered by this member
            // in previous attempts for this assessment.
            $previouslyUsedQuestionIds = AssessmentAttemptQuestion::whereHas(
                'attempt',
                function ($query) use ($assessment, $attempt) {

                    $query->where('user_id', $attempt->user_id)
                        ->where('assessment_id', $assessment->assessment_id);

                }
            )
            ->pluck('question_id')
            ->unique();

            // Prioritize questions that the member has never encountered.
            $freshQuestions = $assessment->questions()
                ->whereNotIn('question_id', $previouslyUsedQuestionIds)
                ->reorder()
                ->inRandomOrder()
                ->limit($questionLimit)
                ->get();

            // Determine how many additional questions are needed.
            $remainingCount = $questionLimit - $freshQuestions->count();

            $additionalQuestions = collect();

            // If unused questions are insufficient, randomly select
            // additional questions from the remaining question bank.
            if ($remainingCount > 0) {

                $additionalQuestions = $assessment->questions()
                    ->whereNotIn(
                        'question_id',
                        $freshQuestions->pluck('question_id')
                    )
                    ->reorder()
                    ->inRandomOrder()
                    ->limit($remainingCount)
                    ->get();

            }

            // Combine and shuffle the selected questions.
            $randomQuestions = $freshQuestions
                ->concat($additionalQuestions)
                ->shuffle()
                ->values();

            // Ensure the required number of questions was selected.
            abort_if(
                $randomQuestions->count() !== $questionLimit,
                403,
                'There are not enough available questions for this assessment.'
            );

            // Save the selected questions for this attempt.
            foreach ($randomQuestions as $index => $question) {

                $lockedAttempt->selectedQuestions()->create([
                    'question_id' => $question->question_id,
                    'order_number' => $index + 1,
                ]);

            }

        });

        // Retrieve the saved randomized questions.
        $attempt->load([
            'selectedQuestions.question.choices'
        ]);

        $questions = $attempt->selectedQuestions->map(function ($selection) {

            $question = $selection->question;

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

                })->values(),
            ];

        })->values();

        // Calculate the actual displayed question count and maximum points.
        $totalQuestions = $questions->count();

        $totalPoints = $questions->sum(function ($question) {
            return (float) $question['points'];
        });

        // Update the attempt's question count and total points.
        $attempt->update([
            'total_questions' => $totalQuestions,
            'total_points' => $totalPoints,
        ]);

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

    // Submit Assessment and Calculate Result
    public function submit(Request $request, $attemptId)
    {
        $validated = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['required', 'integer'],
        ]);

        $attempt = AssessmentAttempt::with('assessment')
            ->where('attempt_id', $attemptId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $this->getEligibleUserCourse($attempt->assessment);

        DB::transaction(function () use ($attemptId, $validated) {

            $attempt = AssessmentAttempt::with('assessment')
                ->where('attempt_id', $attemptId)
                ->where('user_id', Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            if ($attempt->status === 'Submitted') {
                abort(403, 'This assessment has already been submitted.');
            }

            $assessment = $attempt->assessment;

            $selections = $attempt->selectedQuestions()
                ->with('question.choices')
                ->orderBy('order_number')
                ->get();

            $questions = $selections
                ->pluck('question')
                ->filter()
                ->values();

            if (
                $questions->isEmpty() ||
                $questions->count() !== $selections->count()
            ) {
                throw ValidationException::withMessages([
                    'answers' => 'The assigned assessment questions are unavailable. Please contact the administrator.',
                ]);
            }

            $submittedAnswers = $validated['answers'];

            $expectedQuestionIds = $questions
                ->pluck('question_id')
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

                AssessmentAnswer::create([
                    'attempt_id' => $attempt->attempt_id,
                    'question_id' => $question->question_id,
                    'choice_id' => $selectedChoice->choice_id,
                    'is_correct' => $isCorrect,
                    'points_earned' => $pointsEarned,
                ]);
            }

            $scorePercentage = $totalPoints > 0
                ? ($earnedPoints / $totalPoints) * 100
                : 0;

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

            $userId = Auth::user()->user_id;
            // AUTOMATICALLY COMPLETE THE COURSE IF THE MEMBER PASSES.
            if ($result === 'Passed') {

                UserCourse::where('user_id', Auth::id())
                    ->where('course_id', $assessment->course_id)
                    ->update([
                        'enrollment_status' => 'completed',
                    ]);

            }

        });

        // CHECK IF BOTH MANDATORY COURSES ARE COMPLETED.
        app(MandatoryTrainingCompletionService::class)
            ->check(Auth::user());

        return redirect()->route(
            'user.assessments.result',
            $attemptId
        )->with('success', 'Your assessment has been submitted successfully.');
    }

    public function result($attemptId)
    {
        $attempt = AssessmentAttempt::with([
            'assessment',
            'selectedQuestions.question.choices',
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