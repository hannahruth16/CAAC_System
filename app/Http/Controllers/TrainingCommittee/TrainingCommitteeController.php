<?php

namespace App\Http\Controllers\TrainingCommittee;

use App\Http\Controllers\Controller;
use App\Models\UserCourse;
use App\Models\TrainingSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrainingCommitteeController extends Controller
{
    // Display users with verified course payments.
    public function index()
    {
        // Total verified course enrollments
        $totalVerified = UserCourse::whereHas('latestPayment', function ($query) {
            $query->where('payment_status', 'verified');
        })->count();

        // Verified enrollments without a webinar schedule
        $totalForScheduling = UserCourse::whereHas('latestPayment', function ($query) {
            $query->where('payment_status', 'verified');
        })
        ->whereDoesntHave('latestSchedule')
        ->count();

        // Verified enrollments with an assigned schedule
        $totalScheduled = UserCourse::whereHas('latestPayment', function ($query) {
            $query->where('payment_status', 'verified');
        })
        ->whereHas('latestSchedule')
        ->count();

        // Schedules with an enabled assessment
        $totalAssessmentEnabled = UserCourse::whereHas('latestPayment', function ($query) {
            $query->where('payment_status', 'verified');
        })
        ->whereHas('latestSchedule', function ($query) {
            $query->where('assessment_enabled', true);
        })
        ->count();

        // List of verified enrollments
        $userCourses = UserCourse::with([
            'user.registration',
            'course',
            'latestPayment',
            'latestSchedule',
        ])
        ->whereHas('latestPayment', function ($query) {
            $query->where('payment_status', 'verified');
        })
        ->latest()
        ->paginate(10);

        return view('admin.trainingCommittee.dashboard', compact(
            'userCourses',
            'totalVerified',
            'totalForScheduling',
            'totalScheduled',
            'totalAssessmentEnabled'
        ));
    }

    //Display the schedule assignment form.
    public function create(UserCourse $userCourse)
    {
        $userCourse->load([
            'user',
            'course',
            'latestPayment',
            'latestSchedule'
        ]);

        // Only verified payments are eligible.
        abort_unless(
            $userCourse->latestPayment?->payment_status === 'verified',
            403,
            'This course payment has not been verified.'
        );

        return view(
            'admin.trainingCommittee.assign-schedule',
            compact('userCourse')
        );
    }

    // Store a new webinar schedule.
    public function store(Request $request, UserCourse $userCourse)
    {
        abort_unless(
            $userCourse->latestPayment?->payment_status === 'verified',
            403,
            'This course payment has not been verified.'
        );

        $validated = $request->validate([
            'webinar_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'webinar_link' => ['required', 'url', 'max:2048'],
        ]);

        $validated['assessment_enabled'] = false;
        $validated['assigned_by'] = Auth::user()->user_id;

        $userCourse->trainingSchedules()->create($validated);

        return redirect()
            ->route('trainingCommittee.dashboard')
            ->with('success', 'Webinar schedule successfully assigned.');
    }

    //Display the schedule editing form.
    public function edit(UserCourse $userCourse)
    {
        $userCourse->load([
            'user',
            'course',
            'latestPayment',
            'latestSchedule'
        ]);

        abort_unless(
            $userCourse->latestPayment?->payment_status === 'verified',
            403,
            'This course payment has not been verified.'
        );

        $schedule = $userCourse->latestSchedule;

        abort_unless(
            $schedule,
            404,
            'No webinar schedule has been assigned.'
        );

        return view(
            'admin.trainingCommittee.edit-schedule',
            compact('userCourse', 'schedule')
        );
    }

    // Update an existing webinar schedule.
    public function update(
        Request $request,
        UserCourse $userCourse
    ) {
        $userCourse->load([
            'latestPayment',
            'latestSchedule'
        ]);

        abort_unless(
            $userCourse->latestPayment?->payment_status === 'verified',
            403,
            'This course payment has not been verified.'
        );

        $schedule = $userCourse->latestSchedule;

        abort_unless(
            $schedule,
            404,
            'No webinar schedule has been assigned.'
        );

        $validated = $request->validate([
            'webinar_date' => [
                'required',
                'date',
                'after_or_equal:today'
            ],
            'start_time' => [
                'required',
                'date_format:H:i'
            ],
            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time'
            ],
            'webinar_link' => [
                'required',
                'url',
                'max:2048'
            ],
        ]);

        $schedule->update($validated);

        return redirect()
            ->route('trainingCommittee.dashboard')
            ->with(
                'success',
                'Webinar schedule successfully updated.'
            );
    }

    // Display the list of verified enrollments.
    public function listVerifiedEnrollments(Request $request)
    {
        $statuses = [
            'Not Yet Scheduled',
            'Scheduled',
            // 'All',
        ];

        $status = $request->get('status', 'Not Yet Scheduled');

        if (!in_array($status, $statuses)) {
            $status = 'All';
        }

        // BASE QUERY: VERIFIED PAYMENTS ONLY
        $baseQuery = UserCourse::whereHas('latestPayment', function ($paymentQuery) {
            $paymentQuery->whereRaw(
                'LOWER(payment_status) = ?',
                ['verified']
            );
        });

        // STATUS COUNTS
        $statusCounts = [];

        foreach ($statuses as $tab) {

            $countQuery = clone $baseQuery;

            if ($tab === 'Scheduled') {
                $countQuery->whereHas('latestSchedule');
            } elseif ($tab === 'Not Yet Scheduled') {
                $countQuery->whereDoesntHave('latestSchedule');
            }

            $statusCounts[$tab] = $countQuery->count();
        }

        // ENROLLMENT RECORDS
        $query = UserCourse::with([
            'user.registration',
            'course',
            'latestPayment',
            'latestSchedule',
        ])
        ->whereHas('latestPayment', function ($paymentQuery) {
            $paymentQuery->whereRaw(
                'LOWER(payment_status) = ?',
                ['verified']
            );
        });

        // FILTER BY SCHEDULE STATUS
        if ($status === 'Scheduled') {
            $query->whereHas('latestSchedule');
        } elseif ($status === 'Not Yet Scheduled') {
            $query->whereDoesntHave('latestSchedule');
        }

        // SEARCH MEMBER NAME, EMAIL, OR COURSE
        $search = $request->input('search', '');

        if ($search) {

            $search = $request->input('search');

            $query->where(function ($q) use ($search) {

                $q->whereHas('user', function ($userQuery) use ($search) {

                    $userQuery->where('email', 'LIKE', "%{$search}%")

                        ->orWhereHas('registration', function ($registrationQuery) use ($search) {

                            $registrationQuery->where(function ($r) use ($search) {

                                $r->where('first_name', 'LIKE', "%{$search}%")
                                    ->orWhere('middle_name', 'LIKE', "%{$search}%")
                                    ->orWhere('family_name', 'LIKE', "%{$search}%")
                                    ->orWhere('suffix', 'LIKE', "%{$search}%");

                            });

                        });

                })

                // Search user email
                ->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('email', 'LIKE', "%{$search}%");

                })

                // Search course name
                ->orWhereHas('course', function ($courseQuery) use ($search) {

                    $courseQuery->where('course_name', 'LIKE', "%{$search}%");

                });

            });
        }

        $totalVerified = (clone $baseQuery)->count();

        $userCourses = $query
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.trainingCommittee.list-verified-enrollments',
            compact(
                'userCourses',
                'totalVerified',
                'search',
                'statuses',
                'status',
                'statusCounts'
            )
        );
    }

}