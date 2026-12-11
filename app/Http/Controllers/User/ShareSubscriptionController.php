<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ShareSubscription;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ShareSubscriptionController extends Controller
{
    
    /**
     * Display applicant's share subscription payment history.
     */
    public function index()
    {
        $user = Auth::user();

        $registration = $user->registration;

        if (!$registration) {
            abort(404, 'Registration record not found.');
        }

        $shareSubscriptions = $user->shareSubscriptions()
            ->with('verifier')
            ->latest()
            ->paginate(10);

        return view('user.user-share-subscriptions', compact(
            'registration',
            'shareSubscriptions'
        ));
    }

    /**
     * Show the payment submission form.
     */
    public function create()
    {
        $user = Auth::user();

        $registration = $user->registration;

        if (!$registration) {
            abort(404, 'Registration record not found.');
        }

        return view('user.create-share-subscriptions', compact(
            'registration',
            'user'
        ));
    }

    /**
     * Store a new share subscription payment.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $registration = $user->registration;

        if (!$registration) {
            abort(404, 'Registration record not found.');
        }

        $validated = $request->validate([
            'declared_amount' => [
                'required',
                'numeric',
                'min:0.01',
                'max:9999999999.99',
            ],

            'payment_channel' => [
                'required',
                'in:GCash,BDO,MariBank',
            ],

            'transaction_ref_no' => [
                'required',
                'string',
                'max:255',
            ],

            'proof_of_payment' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
        ], [
            'proof_of_payment.required' => 'Please upload your proof of payment.',
            'proof_of_payment.mimes' => 'Only JPG, JPEG, PNG, and PDF files are allowed.',
            'proof_of_payment.max' => 'The uploaded file must not exceed 5MB.',
        ]);

        $filePath = $request->file('proof_of_payment')
            ->store('share-subscriptions', 'public');

        $user->shareSubscriptions()->create([
            'registration_id' => $registration->registration_id,
            'payment_purpose' => 'Share Subscription',
            'declared_amount' => $validated['declared_amount'],
            'payment_channel' => $validated['payment_channel'],
            'transaction_ref_no' => $validated['transaction_ref_no'],
            'proof_of_payment' => $filePath,
            'status' => 'Submitted',
        ]);

        return redirect()
            ->route('user.user-share-subscriptions')
            ->with('success', 'Your Share Subscription payment has been submitted successfully!');
    }

    // Securely view uploaded proof of payment
    public function viewProof($id)
    {
        $payment = ShareSubscription::where('share_subscription_id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $path = $payment->proof_of_payment;

        abort_unless(
            $path && Storage::disk('public')->exists($path),
            404,
            'Proof of payment not found.'
        );

        return Storage::disk('public')->response($path);
    }

    // Securely download uploaded proof of payment
    public function downloadProof($id)
    {
        $payment = ShareSubscription::where('share_subscription_id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $path = $payment->proof_of_payment;

        abort_unless(
            $path && Storage::disk('public')->exists($path),
            404,
            'Proof of payment not found.'
        );

        return Storage::disk('public')->download(
            $path,
            'share-subscription-proof-' . $payment->share_subscription_id
        );
    }

    public function show($id)
    {
        $shareSubscription = ShareSubscription::where(
            'share_subscription_id',
            $id
        )
        ->where('user_id', auth()->id())
        ->firstOrFail();

        $user = auth()->user();

        $registration = Registration::where(
            'user_id',
            $user->user_id
        )->firstOrFail();

        return view('user.view-share-subscriptions', compact(
            'shareSubscription',
            'user',
            'registration'
        ));
    }

    public function edit($id)
    {
        $shareSubscription = ShareSubscription::where(
            'share_subscription_id',
            $id
        )
        ->where('user_id', auth()->id())
        ->where('status', 'returned')
        ->firstOrFail();

        $user = auth()->user();

        $registration = Registration::where(
            'user_id',
            $user->user_id
        )->firstOrFail();

        return view(
            'user.edit-share-subscriptions',
            compact('shareSubscription', 'user', 'registration')
        );
    }

    public function update(Request $request, $id)
    {
        // Retrieve the existing returned payment.
        $shareSubscription = ShareSubscription::where(
            'share_subscription_id',
            $id
        )
        ->where('user_id', auth()->id())
        ->where('status', 'Returned')
        ->firstOrFail();

        // Validate updated payment details.
        $validated = $request->validate([
            'declared_amount' => 'required|numeric|min:0.01|max:9999999999.99',
            'payment_channel' => 'required|in:GCash,BDO,MariBank',
            'transaction_ref_no' => 'required|string|max:255',
            'proof_of_payment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $oldProof = $shareSubscription->proof_of_payment;

        // Replace proof only if the user uploads a new file.
        if ($request->hasFile('proof_of_payment')) {

            $newProof = $request->file('proof_of_payment')
                ->store('share-subscriptions', 'public');

            if (!$newProof) {
                return back()
                    ->withInput()
                    ->with('error', 'Failed to upload proof of payment.');
            }

            $validated['proof_of_payment'] = $newProof;
        }

        // Update the existing payment status.
        $validated['status'] = 'Resubmitted';

        // UPDATE existing database record, NOT INSERT a new one.
        $shareSubscription->update($validated);

        // Delete previous proof only after updating the record.
        if (
            $request->hasFile('proof_of_payment') &&
            $oldProof &&
            $oldProof !== $shareSubscription->proof_of_payment
        ) {
            Storage::disk('public')->delete($oldProof);
        }

        return redirect()
            ->route('user.user-share-subscriptions')
            ->with('success', 'Your share subscription payment has been resubmitted successfully.');
    }

}