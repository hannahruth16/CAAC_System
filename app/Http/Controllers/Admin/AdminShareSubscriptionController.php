<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShareSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\ShareSubscriptionReview;

class AdminShareSubscriptionController extends Controller
{
    // Allow only Treasurer (7) and Administrator (6).
    private function authorizeShareSubscriptionAccess()
    {
        abort_unless(
            auth()->check() &&
            in_array((int) auth()->user()->role_id, [6, 7]),
            403,
            'Unauthorized access.'
        );
    }

    // Display Share Subscription payment management.
    public function index(Request $request)
    {
        $this->authorizeShareSubscriptionAccess();

        $statuses = [
            'Submitted',
            'Returned',
            'Resubmitted',
            'Verified',
            'Rejected',
        ];

        $status = $request->get('status', 'Submitted');

        if (!in_array($status, $statuses)) {
            $status = 'All';
        }

        // STATUS COUNTS
        $statusCounts = [];

        foreach ($statuses as $tab) {
            $statusCounts[$tab] = ShareSubscription::where('status', $tab)->count();
        }

        // PAYMENT RECORDS
        $query = ShareSubscription::with([
            'user.registration',
            'registration',
            'verifier',
        ]);

        // FILTER BY STATUS
        $query->where('status', $status);

        // SEARCH
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {

                $q->where('transaction_ref_no', 'LIKE', "%{$search}%")
                    ->orWhere('payment_channel', 'LIKE', "%{$search}%")
                    ->orWhere('payment_purpose', 'LIKE', "%{$search}%")
                    ->orWhereHas('registration', function ($registrationQuery) use ($search) {

                        $registrationQuery->where(function ($r) use ($search) {
                            $r->where('registration_no', 'LIKE', "%{$search}%")
                                ->orWhere('first_name', 'LIKE', "%{$search}%")
                                ->orWhere('middle_name', 'LIKE', "%{$search}%")
                                ->orWhere('family_name', 'LIKE', "%{$search}%")
                                ->orWhere('email', 'LIKE', "%{$search}%")
                                ->orWhere('mobile_no', 'LIKE', "%{$search}%");
                        });

                    })
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('email', 'LIKE', "%{$search}%");
                    });

            });
        }

        $shareSubscriptions = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.share-subscriptions.list-of-share-subscriptions', compact(
            'shareSubscriptions',
            'statuses',
            'status',
            'statusCounts'
        ));
    }

    // Display Share Subscription payment details.
    public function show($id)
    {
        $this->authorizeShareSubscriptionAccess();

        $shareSubscription = ShareSubscription::with([
            'user.registration',
            'registration',
            'verifier',
            'reviews.reviewer',
        ])->findOrFail($id);

        $user = $shareSubscription->user;
        $registration = $shareSubscription->registration
            ?? $user?->registration;

        // APPLICANT NAME
        $applicantName = $registration
            ? ucwords(strtolower(
                collect([
                    $registration->first_name,
                    $registration->middle_name,
                    $registration->family_name,
                    $registration->suffix,
                ])->filter(fn ($value) => filled($value))->implode(' ')
            ))
            : 'N/A';

        // REGISTRATION STATUS
        $registrationStatus = $registration?->status ?? 'Pending';

        // MEMBERSHIP CLASSIFICATION
        $membershipType = strtolower($registrationStatus) === 'approved'
            ? 'Initial Membership'
            : 'Applicant';

        // PAYMENT STATUS
        $status = strtolower($shareSubscription->status ?? 'submitted');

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

        return view('admin.share-subscriptions.show', compact(
            'shareSubscription',
            'user',
            'registration',
            'applicantName',
            'registrationStatus',
            'membershipType',
            'status',
            'statusClasses',
            'statusLabels',
        ));
    }
 
    // Approve Share Subscription payment.
    public function approve($id)
    {
        $this->authorizeShareSubscriptionAccess();

        DB::transaction(function () use ($id) {

            $shareSubscription = ShareSubscription::where('status', [
                'submitted',
                'resubmitted'
            ])
                ->lockForUpdate()
                ->findOrFail($id);

            // Ensure payment proof exists.
            abort_unless(
                $shareSubscription->proof_of_payment &&
                Storage::disk('public')->exists(
                    $shareSubscription->proof_of_payment
                ),
                422,
                'Cannot approve payment without a valid proof of payment.'
            );

            $remarks = 'Share Subscription payment successfully verified.';

            // UPDATE SHARE SUBSCRIPTION
            $shareSubscription->update([
                'status' => 'Verified',
                'verified_by' => auth()->user()->user_id,
                'verified_at' => now(),
                'admin_remarks' => $remarks,
            ]);

            // SAVE REVIEW HISTORY
            ShareSubscriptionReview::create([
                'share_subscription_id' => $shareSubscription->share_subscription_id,
                'reviewed_by' => auth()->user()->user_id,
                'decision' => 'Verified',
                'remarks' => $remarks,
                'reviewed_at' => now(),
            ]);

        });

        return redirect()
            ->route('treasurer.share-subscriptions.show', $id)
            ->with('success', 'Share Subscription payment has been successfully approved.');
    }
    
    // Reject Share Subscription payment.
    public function reject(Request $request, $id)
    {
        $this->authorizeShareSubscriptionAccess();

        $request->validate([
            'remarks' => 'required|string|min:5|max:1000',
        ]);

        DB::transaction(function () use ($request, $id) {

            $shareSubscription = ShareSubscription::where('status', [
                'submitted',
                'resubmitted'
            ])
                ->lockForUpdate()
                ->findOrFail($id);

            // UPDATE SHARE SUBSCRIPTION
            $shareSubscription->update([
                'status' => 'Rejected',
                'admin_remarks' => $request->remarks,
            ]);

            // SAVE REVIEW HISTORY
            ShareSubscriptionReview::create([
                'share_subscription_id' => $shareSubscription->share_subscription_id,
                'reviewed_by' => auth()->user()->user_id,
                'decision' => 'Rejected',
                'remarks' => $request->remarks,
                'reviewed_at' => now(),
            ]);

        });

        return redirect()
            ->route('treasurer.share-subscriptions.show', $id)
            ->with('success', 'Share Subscription payment has been rejected.');
    }

    // Securely view uploaded proof of payment.
    public function viewProof($id)
    {
        $this->authorizeShareSubscriptionAccess();

        $shareSubscription = ShareSubscription::findOrFail($id);

        $path = $shareSubscription->proof_of_payment;

        abort_unless(
            $path && Storage::disk('public')->exists($path),
            404,
            'Proof of payment not found.'
        );

        return Storage::disk('public')->response($path);
    }

    // Securely download uploaded proof of payment.
    public function downloadProof($id)
    {
        $this->authorizeShareSubscriptionAccess();

        $shareSubscription = ShareSubscription::findOrFail($id);

        $path = $shareSubscription->proof_of_payment;

        abort_unless(
            $path && Storage::disk('public')->exists($path),
            404,
            'Proof of payment not found.'
        );

        return Storage::disk('public')->download(
            $path,
            'share-subscription-proof-' . $shareSubscription->share_subscription_id
        );
    }

    // Return share subscription payment for correction.
    public function returnPayment(Request $request, $id)
    {
        $this->authorizeShareSubscriptionAccess();

        $request->validate([
            'remarks' => 'required|string|min:5|max:1000',
        ]);

        DB::transaction(function () use ($request, $id) {

            $shareSubscription = ShareSubscription::where('status', [
                'submitted',
                'resubmitted'
            ])
                ->lockForUpdate()
                ->findOrFail($id);

            // Save the review history.
            ShareSubscriptionReview::create([
                'share_subscription_id' => $shareSubscription->share_subscription_id,
                'reviewed_by' => auth()->user()->user_id,
                'decision' => 'Returned',
                'remarks' => $request->remarks,
                'reviewed_at' => now(),
            ]);

            // Update the subscription status.
            $shareSubscription->update([
                'status' => 'Returned',
                'admin_remarks' => $request->remarks,
            ]);
        });

        return redirect()
        ->route('treasurer.share-subscriptions.show', $id)
        ->with('success', 'Share subscription payment has been returned for correction.');
    }
}