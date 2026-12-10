<?php

namespace App\Http\Controllers\Admin;

use App\Models\Course;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\UserCourse;
use App\Models\AssessmentAttempt;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\MandatoryTrainingCompletionService;


class CourseController extends Controller
{
    public function index () {
        $totalCourses = Course::count();

        $recentCourses = Course::latest()
        ->take(5)
        ->get();

        return view('admin.courses.course-management', compact(
            'totalCourses',
            'recentCourses'
        ));
    }

    public function createCourse(Request $request) {
        return view ('admin.courses.create-course');
    }


    public function addCourse(Request $request)
    {
        $validated = $request->validate([
            'course_code' => 'required|string|max:255',
            'course_name' => 'required|string|max:255',
            'course_description' => 'required|string',
            'course_introduction' => 'required|string',
            'course_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'course_amount' => 'required|numeric|min:0',
            'course_status' => 'required|in:Draft,Publish',
            'course_version' => 'required|string|max:50',
            'is_mandatory' => 'required|boolean',
            'has_assessment' => 'required|boolean',
        ]);

        // Upload course image
        if ($request->hasFile('course_image')) {
            $validated['course_image'] = $request->file('course_image')
                ->store('courses', 'public');
        }

        Course::create($validated);

        return redirect()
            ->route('admin.courses.course-management')
            ->with('success', 'Course successfully added!');
    }

    public function viewCourse($course_id) {
        $course = Course::findOrFail($course_id);

        return view('admin.courses.view-course', compact('course'));
    }

    public function editCourse($course_id) {
        $course = Course::findOrFail($course_id); 

        return view('admin.courses.edit-course', compact('course'));
    }
    
    public function updateCourse(Request $request, $course_id)
    {
        $course = Course::findOrFail($course_id);

        $validated = $request->validate([
            'course_code' => 'required|string|max:255',
            'course_name' => 'required|string|max:255',
            'course_description' => 'required|string',
            'course_introduction' => 'required|string',
            'course_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'remove_course_image' => 'nullable|boolean',
            'course_status' => 'required|in:Draft,Publish',
            'is_mandatory' => 'required|boolean',
            'course_amount' => 'required|numeric|min:0',
            'course_version' => 'required|string|max:50',
            'has_assessment' => 'required|boolean',
        ]);

        // Remove existing image
        if ($request->boolean('remove_course_image') && $course->course_image) {

            Storage::disk('public')->delete($course->course_image);

            $validated['course_image'] = null;
        }

        // Upload replacement image
        if ($request->hasFile('course_image')) {

            if ($course->course_image) {
                Storage::disk('public')->delete($course->course_image);
            }

            $validated['course_image'] = $request->file('course_image')
                ->store('courses', 'public');
        }

        // Remove the control field before updating
        unset($validated['remove_course_image']);

        $course->update($validated);

        return redirect()
            ->route('admin.courses.viewCourse', $course->course_id)
            ->with('success', 'Course updated successfully!');
    }

    // User views
    public function showMandatoryCourse()
    {
        $userId = auth()->user()->user_id;

        $mandatory_courses = Course::where('is_mandatory', true)
            ->where('course_status', 'Publish')
            ->with([
                'userCourses' => function ($query) use ($userId) {
                    $query->where('user_id', $userId)
                        ->with([
                            'latestPayment',
                            'latestSchedule'
                        ]);
                }
            ])
            ->latest()
            ->get();

        // GET LATEST ASSESSMENT ATTEMPT PER COURSE
        $mandatory_courses->each(function ($course) use ($userId) {

            $course->latestAttempt = AssessmentAttempt::where('user_id', $userId)
                ->whereHas('assessment', function ($query) use ($course) {
                    $query->where('course_id', $course->course_id);
                })
                ->orderByDesc('submitted_at')
                ->first();

        });

        // TOTAL MANDATORY COURSES
        $totalCourses = $mandatory_courses->count();

        // COURSES FOR PAYMENT
        $forPayment = $mandatory_courses->filter(function ($course) {
            if ($course->course_amount <= 0) {
                return false;
            }

            $userCourse = $course->userCourses->first();
            $payment = $userCourse?->latestPayment;

            return !$payment || $payment->payment_status !== 'verified';
        })->count();

        // COURSES WITH WEBINAR SCHEDULE
        $scheduledCourses = $mandatory_courses->filter(function ($course) {
            $userCourse = $course->userCourses->first();

            return $userCourse?->latestSchedule !== null;
        })->count();

        return view('admin.courses.mandatory-course', compact(
            'mandatory_courses',
            'totalCourses',
            'forPayment',
            'scheduledCourses'
        ));
    }

    public function viewUserCourse($course_id)
    {
        $course = Course::where('course_id', $course_id)
            ->where('is_mandatory', true)
            ->where('course_status', 'Publish')
            ->firstOrFail();

        $userCourse = UserCourse::with([
            'payments.reviews.reviewer',
            'latestPayment.latestReview.reviewer',
            'latestSchedule',
        ])
        ->where('user_id', auth()->user()->user_id)
        ->where('course_id', $course->course_id)
        ->first();

        // GET LATEST WEBINAR SCHEDULE
        $schedule = $userCourse?->latestSchedule;

        // GET LATEST ASSESSMENT ATTEMPT
        $latestAttempt = AssessmentAttempt::with('assessment')
            ->where('user_id', auth()->user()->user_id)
            ->whereHas('assessment', function ($query) use ($course) {
                $query->where('course_id', $course->course_id);
            })
            ->where('status', 'Submitted')
            ->orderByDesc('attempt_id')
            ->first();

        return view('admin.courses.user-view-course', compact(
            'course',
            'userCourse',
            'schedule',
            'latestAttempt'
        ));
    }

    public function showNonMandatoryCourse() {
        $non_mandatory_courses = Course::where('is_mandatory', false)->get();

        return view('admin.courses.non-mandatory-course', compact('non_mandatory_courses'));
    }

    // Mark course as completed (for courses without assessments)
    public function completeCourse($course_id)
    {
        $userId = Auth::user()->user_id;

        $course = Course::where('course_id', $course_id)
            ->where('is_mandatory', true)
            ->where('course_status', 'Publish')
            ->firstOrFail();

        // Only courses without assessments can use this action.
        abort_if(
            $course->has_assessment,
            403,
            'This course requires an assessment.'
        );

        // Get the logged-in user's enrollment for this course.
        $userCourse = UserCourse::where('user_id', $userId)
            ->where('course_id', $course->course_id)
            ->firstOrFail();

        // Require verified payment for paid courses.
        if ($course->course_amount > 0) {
            abort_unless(
                $userCourse->latestPayment?->payment_status === 'verified',
                403,
                'Your course payment must be verified first.'
            );
        }

        // Require an assigned webinar schedule.
        $schedule = $userCourse->latestSchedule;

        abort_unless($schedule, 403, 'No webinar schedule has been assigned.');

        // Allow completion on the scheduled webinar date.
        $webinarDate = \Carbon\Carbon::parse(
            $schedule->webinar_date,
            'Asia/Manila'
        )->toDateString();

        abort_unless(
            $webinarDate === now('Asia/Manila')->toDateString(),
            403,
            'You can only mark this course as completed on its scheduled webinar date.'
        );

        // Prevent changing the status again if already completed.
        if ($userCourse->enrollment_status === 'completed') {
            return back()->with('info', 'This course is already marked as completed.');
        }

        $userCourse->enrollment_status = 'completed';
        $userCourse->save();

        // CHECK IF BOTH MANDATORY COURSES ARE COMPLETED.
        app(MandatoryTrainingCompletionService::class)
            ->check(Auth::user());

        return back()->with(
            'success',
            'Congratulations! You have marked this course as completed.'
        );
    }

    //Delete Course
    public function destroy($course_id)
    {
        // Find course using course_id
        $course = Course::where('course_id', $course_id)->firstOrFail();

        // Prevent deletion if course has existing enrollments
        $hasEnrollments = UserCourse::where('course_id', $course_id)->exists();

        // Prevent deletion if course has existing assessments
        $hasAssessments = \App\Models\Assessment::where('course_id', $course_id)->exists();

        if ($hasEnrollments || $hasAssessments) {

            return redirect()
                ->route('admin.courses.course-management')
                ->with('error', 'This course cannot be deleted because it already has existing enrollments or assessments.');
        }

        // Delete course record
        $course->delete();

        // Delete uploaded course image
        if ($course->course_image) {
            Storage::disk('public')->delete($course->course_image);
        }

        return redirect()
            ->route('admin.courses.course-management')
            ->with('success', 'Course successfully deleted!');
    }

}
