<?php

namespace App\Http\Controllers\Treasurer;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\PaymentReview;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TreasurerPaymentController extends Controller
{
    
    //Ensure that only the Treasurer can access this controller.
    private function authorizeTreasurer()
    {
        abort_unless(
            auth()->check() && in_array((int) auth()->user()->role_id, [6, 7]),
            403,
            'Unauthorized access.'
        );
    }
    
    //Display Treasurer dashboard.
    public function index()
    {
        $this->authorizeTreasurer();

        $payments = Payment::with([
            'userCourse.user.registration',
            'userCourse.course'
        ])
        ->whereIn('payment_status', ['submitted', 'resubmitted'])
        ->latest('submitted_at')
        ->paginate(10);

        $totalPending = Payment::where('payment_status', 'submitted')->count();

        $totalResubmitted = Payment::where('payment_status', 'resubmitted')->count();

        $totalApproved = Payment::where('payment_status', 'verified')->count();

        $totalReturned = Payment::where('payment_status', 'returned')->count();

        $totalRejected = Payment::where('payment_status', 'rejected')->count();

        return view('admin.treasurer.dashboard', compact(
            'payments',
            'totalPending',
            'totalResubmitted',
            'totalApproved',
            'totalReturned',
            'totalRejected',
        ));
    }

    //Display payment details.
    public function show($id)
    {
        $this->authorizeTreasurer();

        $payment = Payment::with([
            'userCourse.user.registration',
            'userCourse.course',
            'latestReview'
        ])->findOrFail($id);

        // Applicant information
        $user = $payment->userCourse?->user;
        $registration = $user?->registration;

        // Complete applicant name
        $applicantName = $registration
            ? ucwords(strtolower(
                collect([
                    $registration->first_name,
                    $registration->middle_name,
                    $registration->family_name,
                    $registration->suffix,
                ])->filter(fn($value) => filled($value))->implode(' ')
            ))
            : 'N/A';

        // Course information
        $course = $payment->userCourse?->course;

        $courseName = $course?->course_name
            ?? $course?->name
            ?? $course?->title
            ?? 'Mandatory Course';

        $payments = Payment::with('userCourse.courses')->get();

        // Registration status
        $registrationStatus = $registration?->status ?? 'Pending';

        // Membership classification
        $membershipType = $registrationStatus === 'Approved'
            ? 'Initial Membership'
            : 'Applicant';

        // Payment status
        $status = strtolower($payment->payment_status ?? 'submitted');

        $statusClasses = [
            'submitted' => 'bg-warning text-dark',
            'verified' => 'bg-success',
            'returned' => 'bg-info text-dark',
            'rejected' => 'bg-danger',
        ];

        $statusLabels = [
            'submitted' => 'For Verification',
            'resubmitted' => 'Resubmitted',
            'verified' => 'Verified',
            'returned' => 'Returned',
            'rejected' => 'Rejected',
        ];

        // Latest Treasurer review
        $latestReview = $payment->latestReview;

        return view('admin.treasurer.payment-show', compact(
            'payment',
            'user',
            'registration',
            'applicantName',
            'courseName',
            'registrationStatus',
            'membershipType',
            'status',
            'statusClasses',
            'statusLabels',
            'latestReview'
        ));
    }

    //Approve payment.
    public function approve($id)
    {
        $this->authorizeTreasurer();

        DB::transaction(function () use ($id) {

            $payment = Payment::whereIn('payment_status', [
                'submitted',
                'resubmitted'
            ])
            ->lockForUpdate()
            ->findOrFail($id);

            // Record payment review
            PaymentReview::create([
                'payment_id' => $payment->id,
                'reviewed_by' => auth()->user()->user_id,
                'decision' => 'approved',
                'remarks' => 'Payment successfully verified.',
                'reviewed_at' => now(),
            ]);

            // Update payment status
            $payment->update([
                'payment_status' => 'verified',
            ]);

            // Update enrollment status in user_courses table
            $payment->userCourse()->update([
                'enrollment_status' => 'payment_verified',
            ]);
        });

        return redirect()
            ->route('treasurer.dashboard')
            ->with('success', 'Payment has been successfully approved.');
    }

    //Return payment for correction.
    public function returnPayment(Request $request, $id)
    {
        $this->authorizeTreasurer();

        $request->validate([
            'remarks' => 'required|string|min:5|max:1000',
        ]);

        DB::transaction(function () use ($request, $id) {

            $payment = Payment::whereIn('payment_status', [
                'submitted',
                'resubmitted'
            ])
            ->lockForUpdate()
            ->findOrFail($id);

            PaymentReview::create([
                'payment_id' => $payment->id,
                'reviewed_by' => auth()->user()->user_id,
                'decision' => 'returned',
                'remarks' => $request->remarks,
                'reviewed_at' => now(),
            ]);

            $payment->update([
                'payment_status' => 'returned',
            ]);
        });

        return redirect()
            ->route('treasurer.dashboard')
            ->with('success', 'Payment has been returned with remarks.');
    }

    //Reject payment.
    public function reject(Request $request, $id)
    {
        $this->authorizeTreasurer();

        $request->validate([
            'remarks' => 'required|string|max:1000',
        ]);

        DB::transaction(function () use ($request, $id) {

            $payment = Payment::whereIn('payment_status', [
                'submitted',
                'resubmitted'
            ])
            ->lockForUpdate()
            ->findOrFail($id);

            PaymentReview::create([
                'payment_id' => $payment->id,
                'reviewed_by' => auth()->user()->user_id,
                'decision' => 'rejected',
                'remarks' => $request->remarks,
                'reviewed_at' => now(),
            ]);

            $payment->update([
                'payment_status' => 'rejected',
            ]);
        });

        return redirect()
            ->route('treasurer.dashboard')
            ->with('success', 'Payment has been rejected.');
    }

    //Securely view uploaded proof of payment.
    public function viewReceipt($id)
    {
        $this->authorizeTreasurer();

        $payment = Payment::findOrFail($id);

        $path = $payment->proof_of_payment;

        abort_unless(
            $path && Storage::disk('local')->exists($path),
            404,
            'Receipt not found.'
        );

        return Storage::disk('local')->response($path);
    }

    //Securely download uploaded proof of payment.
    public function downloadReceipt($id)
    {
        $this->authorizeTreasurer();

        $payment = Payment::findOrFail($id);

        $path = $payment->proof_of_payment;

        abort_unless(
            $path && Storage::disk('local')->exists($path),
            404,
            'Receipt not found.'
        );

        return Storage::disk('local')->download(
            $path,
            'payment-receipt-' . $payment->id
        );
    }

    public function paymentManagement(Request $request)
    {
        $statuses = [
            'Submitted',
            'Resubmitted',
            'Returned',
            'Verified',
            'Rejected',
            // 'All',
        ];

        $status = $request->get('status', 'Submitted');

        if (!in_array($status, $statuses)) {
            $status = 'All';
        }

        // STATUS COUNTS
        $statusCounts = [];

        foreach ($statuses as $tab) {

            $query = Payment::query();

            if ($tab !== 'All') {
                $query->whereRaw(
                    'LOWER(payment_status) = ?',
                    [strtolower($tab)]
                );
            }

            $statusCounts[$tab] = $query->count();
        }

        // PAYMENT RECORDS
        $query = Payment::with([
            'userCourse.user.registration',
            'userCourse.course',
        ]);

        // FILTER BY STATUS
        if ($status !== 'All') {
            $query->whereRaw(
                'LOWER(payment_status) = ?',
                [strtolower($status)]
            );
        }

        // SEARCH
        if ($request->filled('search')) {

            $search = $request->input('search');

            $query->whereHas('userCourse', function ($q) use ($search) {

                $q->where(function ($subQuery) use ($search) {

                    // Search applicant information from registrations table
                    $subQuery->whereHas('user.registration', function ($registrationQuery) use ($search) {

                        $registrationQuery->where(function ($r) use ($search) {

                            $r->where('registration_no', 'LIKE', "%{$search}%")
                                ->orWhere('first_name', 'LIKE', "%{$search}%")
                                ->orWhere('middle_name', 'LIKE', "%{$search}%")
                                ->orWhere('family_name', 'LIKE', "%{$search}%")
                                ->orWhere('mobile_no', 'LIKE', "%{$search}%")
                                ->orWhere('email', 'LIKE', "%{$search}%");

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

            });
        }

        $payments = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.treasurer.list-of-payment', compact(
            'payments',
            'statuses',
            'status',
            'statusCounts'
        ));
    }

}