<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssessmentQuestionController extends Controller
{
    /**
     * Display questions under a selected assessment.
     */
    public function index($assessment_id)
    {
        $assessment = Assessment::with([
            'questions.choices'
        ])->findOrFail($assessment_id);

        $questions = $assessment->questions;

        return view(
            'admin.assessments.questions-management',
            compact('assessment', 'questions')
        );
    }

    /**
     * Display add question form.
     */
    public function create($assessment_id)
    {
        $assessment = Assessment::findOrFail($assessment_id);

        return view(
            'admin.assessments.add-question',
            compact('assessment')
        );
    }

    /**
     * Store a new question and its choices.
     */
    public function store(Request $request, $assessment_id)
    {
        $assessment = Assessment::findOrFail($assessment_id);

        $validated = $request->validate([
            'question_text' => [
                'required',
                'string',
            ],

            'points' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'choices' => [
                'required',
                'array',
                'min:2',
                'max:6',
            ],

            'choices.*' => [
                'required',
                'string',
                'max:1000',
            ],

            'correct_choice' => [
                'required',
                'integer',
                'between:0,5',
            ],
        ]);

        // Ensure the selected correct choice exists.
        if (!array_key_exists(
            $validated['correct_choice'],
            $validated['choices']
        )) {
            return back()
                ->withErrors([
                    'correct_choice' => 'Please select a valid correct answer.'
                ])
                ->withInput();
        }

        DB::transaction(function () use (
            $assessment,
            $validated
        ) {
            $nextOrder = $assessment->questions()->count() + 1;

            $question = AssessmentQuestion::create([
                'assessment_id' => $assessment->assessment_id,
                'question_text' => $validated['question_text'],
                'question_type' => 'multiple_choice',
                'points' => $validated['points'],
                'order_number' => $nextOrder,
            ]);

            foreach ($validated['choices'] as $index => $choice) {

                $question->choices()->create([
                    'choice_text' => $choice,
                    'is_correct' => (
                        (int) $validated['correct_choice'] === $index
                    ),
                    'order_number' => $index + 1,
                ]);
            }
        });

        return redirect()
            ->route('admin.assessments.questions', $assessment_id)
            ->with('success', 'Question successfully added!');
    }


    /**
     * Display edit question form.
     */
    public function edit($assessment_id, $question_id)
    {
        $assessment = Assessment::findOrFail($assessment_id);

        $question = AssessmentQuestion::with('choices')
            ->where('assessment_id', $assessment_id)
            ->findOrFail($question_id);

        return view(
            'admin.assessments.edit-question',
            compact('assessment', 'question')
        );
    }

    /**
     * Update question and its answer choices.
     */
    public function update(Request $request, $assessment_id, $question_id)
    {
        $assessment = Assessment::findOrFail($assessment_id);

        $question = AssessmentQuestion::where(
            'assessment_id',
            $assessment_id
        )->findOrFail($question_id);

        $validated = $request->validate([
            'question_text' => [
                'required',
                'string',
            ],

            'points' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'choices' => [
                'required',
                'array',
                'min:2',
                'max:6',
            ],

            'choices.*' => [
                'required',
                'string',
                'max:1000',
            ],

            'correct_choice' => [
                'required',
                'integer',
                'min:0',
                'max:5',
            ],
        ]);

        if (!array_key_exists(
            $validated['correct_choice'],
            $validated['choices']
        )) {
            return back()
                ->withErrors([
                    'correct_choice' => 'Please select a valid correct answer.'
                ])
                ->withInput();
        }

        DB::transaction(function () use ($question, $validated) {

            // Update question information.
            $question->update([
                'question_text' => $validated['question_text'],
                'points' => $validated['points'],
            ]);

            // Replace existing choices with updated choices.
            $question->choices()->delete();

            foreach ($validated['choices'] as $index => $choice) {

                $question->choices()->create([
                    'choice_text' => $choice,
                    'is_correct' => (
                        (int) $validated['correct_choice'] === $index
                    ),
                    'order_number' => $index + 1,
                ]);
            }
        });

        return redirect()
            ->route('admin.assessments.questions', $assessment_id)
            ->with('success', 'Question successfully updated!');
    }

    /**
     * Delete question and its associated choices.
     */
    public function destroy($assessment_id, $question_id)
    {
        $assessment = Assessment::findOrFail($assessment_id);

        $question = AssessmentQuestion::where(
            'assessment_id',
            $assessment_id
        )->findOrFail($question_id);

        $question->delete();

        // Reorder remaining questions.
        $assessment->questions()
            ->orderBy('order_number')
            ->get()
            ->values()
            ->each(function ($item, $index) {
                $item->update([
                    'order_number' => $index + 1,
                ]);
            });

        return redirect()
            ->route('admin.assessments.questions', $assessment_id)
            ->with('success', 'Question successfully deleted!');
    }

    /**
     * Update the number of questions displayed per attempt.
     */
    public function updateQuestionLimit(Request $request, $assessment_id)
    {
        $assessment = Assessment::findOrFail($assessment_id);

        $totalAvailableQuestions = $assessment->questions()->count();

        $validated = $request->validate([
            'question_limit' => [
                'required',
                'integer',
                'min:1',
                'max:' . $totalAvailableQuestions,
            ],
        ], [
            'question_limit.max' =>
                'The question limit cannot exceed the total available questions.',
        ]);

        $assessment->update([
            'question_limit' => $validated['question_limit'],
        ]);

        return redirect()
            ->route('admin.assessments.questions', $assessment_id)
            ->with('success', 'Assessment question limit successfully updated!');
    }

}