<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\UserCourse;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CoursePaymentController extends Controller
{
    
    public function submit(Request $request, $course_id)
    {
        $request->validate([
            'proof_of_payment' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
            'reference_number' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        $course = Course::where('course_id', $course_id)
            ->where('is_mandatory', true)
            ->where('course_status', 'Publish')
            ->firstOrFail();

        if ($course->course_amount <= 0) {
            return back()->with('error', 'This course does not require payment.');
        }

        $userCourse = UserCourse::firstOrCreate(
            [
                'user_id' => auth()->user()->user_id,
                'course_id' => $course->course_id,
            ],
            [
                'enrollment_status' => 'pending_payment',
            ]
        );

        // Get the latest existing payment
        $latestPayment = $userCourse->payments()
            ->latest('id')
            ->first();

        // Only allow a new submission if there is no payment
        // or the previous payment was returned.
        if ($latestPayment && !in_array(
            $latestPayment->payment_status,
            ['returned']
        )) {
            return back()->with(
                'error',
                'You cannot submit another payment while your current payment is pending, resubmitted, or verified.'
            );
        }

        $newProofPath = null;
        $oldProofPath = null;

        try {

            DB::transaction(function () use (
                $request,
                $userCourse,
                $course,
                $latestPayment,
                &$newProofPath,
                &$oldProofPath
            ) {

                // Store the new proof of payment
                $newProofPath = $request->file('proof_of_payment')
                    ->store('payment-proofs', 'local');

                if ($latestPayment) {

                    // RESUBMISSION: Update the existing payment record
                    $oldProofPath = $latestPayment->proof_of_payment;

                    $latestPayment->update([
                        'amount' => $course->course_amount,
                        'reference_number' => $request->reference_number,
                        'proof_of_payment' => $newProofPath,
                        'payment_status' => 'resubmitted',
                        'submitted_at' => now(),
                    ]);

                } else {

                    // FIRST SUBMISSION: Create a new payment record
                    Payment::create([
                        'user_course_id' => $userCourse->id,
                        'amount' => $course->course_amount,
                        'reference_number' => $request->reference_number,
                        'proof_of_payment' => $newProofPath,
                        'payment_status' => 'submitted',
                        'submitted_at' => now(),
                    ]);

                }

                $userCourse->update([
                    'enrollment_status' => 'payment_submitted',
                ]);

            });

            // Delete the previous proof only after successful update
            if ($oldProofPath && $oldProofPath !== $newProofPath) {
                Storage::disk('local')->delete($oldProofPath);
            }

        } catch (\Throwable $e) {

            // Clean up newly uploaded file if submission fails
            if ($newProofPath) {
                Storage::disk('local')->delete($newProofPath);
            }

            throw $e;
        }

        return back()->with(
            'success',
            $latestPayment
                ? 'Your corrected proof of payment has been resubmitted successfully. Please wait for Treasurer validation.'
                : 'Your proof of payment has been submitted successfully. Please wait for Treasurer validation.'
        );
    }


    public function viewProof($id)
    {
        $payment = Payment::with('userCourse')->findOrFail($id);

        // Verify payment ownership
        abort_unless(
            $payment->userCourse &&
            $payment->userCourse->user_id == auth()->id(),
            403,
            'Unauthorized access.'
        );

        // Get uploaded proof path
        $path = $payment->proof_of_payment;

        // Check if file exists
        abort_unless(
            $path && Storage::disk('local')->exists($path),
            404,
            'Payment proof not found.'
        );

        return Storage::disk('local')->response($path);
    }

}