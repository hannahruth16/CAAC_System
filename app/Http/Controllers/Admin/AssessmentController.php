<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\AssessmentAttempt;

class AssessmentController extends Controller
{
    /**
     * Display assessment management.
     */
    public function index(Request $request)
    {
        $query = Assessment::with('course');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('assessment_code', 'LIKE', "%{$search}%")
                    ->orWhere('assessment_title', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        $assessments = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.assessments.assessment', compact('assessments'));
    }

    /**
     * Display add assessment form.
     */
    public function add()
    {
        $courses = Course::orderBy('course_id', 'desc')->get();

        return view('admin.assessments.add-assessment', compact('courses'));
    }

    /**
     * Store new assessment.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => [
                'required',
                'exists:courses,course_id',
            ],

            'assessment_code' => [
                'required',
                'string',
                'max:50',
                'unique:assessments,assessment_code',
            ],

            'assessment_title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'assessment_type' => [
                'required',
                Rule::in(['multiple_choice']),
            ],

            'status' => [
                'required',
                Rule::in(['Draft', 'Published']),
            ],

            'passing_score' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
        ]);

        $validated['created_by'] = Auth::user()->user_id;

        Assessment::create($validated);

        return redirect()
            ->route('admin.assessments.assessment')
            ->with('success', 'Assessment successfully added!');
    }

    /**
     * Display assessment details.
     */
    public function view($id)
    {
        $assessment = Assessment::with([
            'course',
            'creator',
            'updater'
        ])->findOrFail($id);

        return view('admin.assessments.view-assessment', compact('assessment'));
    }
    /**
     * Display edit assessment form.
     */
    public function edit($assessment_id)
    {
        $assessment = Assessment::findOrFail($assessment_id);

        $courses = Course::orderBy('course_name', 'asc')->get();

        return view('admin.assessments.edit-assessment', compact(
            'assessment',
            'courses'
        ));
    }

    /**
     * Update assessment.
     */
    public function update(Request $request, $assessment_id)
    {
        $assessment = Assessment::findOrFail($assessment_id);

        $validated = $request->validate([
            'course_id' => [
                'required',
                'exists:courses,course_id',
            ],

            'assessment_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('assessments', 'assessment_code')
                    ->ignore($assessment->assessment_id, 'assessment_id'),
            ],

            'assessment_title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'assessment_type' => [
                'required',
                Rule::in(['multiple_choice']),
            ],

            'status' => [
                'required',
                Rule::in(['Draft', 'Published']),
            ],

            'passing_score' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
        ]);

        $validated['updated_by'] = Auth::user()->user_id;

        $assessment->update($validated);

        return redirect()
            ->route('admin.assessments.assessment')
            ->with('success', 'Assessment successfully updated!');
    }

    /**
     * Delete assessment.
     */
    public function delete($id)
    {
        $assessment = Assessment::findOrFail($id);

        // Prevent deletion if there are existing assessment attempts
        if (AssessmentAttempt::where('assessment_id', $id)->exists()) {

            return redirect()
                ->route('admin.assessments.assessment')
                ->with('error', 'This assessment cannot be deleted because members already have assessment attempts.');
        }

        // Delete assessment
        $assessment->delete();

        return redirect()
            ->route('admin.assessments.assessment')
            ->with('success', 'Assessment successfully deleted!');
    }
}
