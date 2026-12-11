@extends('layouts.app')

@section('title', 'View Share Subscription')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-2" style="color: #00441b;">
                Share Subscription Payment
            </h3>

            <p class="text-muted mb-0">
                View your submitted share subscription payment details.
            </p>
        </div>

        <a href="{{ route('user.user-share-subscriptions') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>

    </div>

    {{-- PAYMENT STATUS --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-3">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>
                    <h6 class="fw-bold mb-1">Payment Status</h6>

                    @if($shareSubscription->status === 'Verified')

                        <span class="badge bg-success">
                            Verified
                        </span>

                    @elseif($shareSubscription->status === 'Returned')

                        <span class="badge bg-danger">
                            Returned
                        </span>

                    @elseif($shareSubscription->status === 'Submitted')

                        <span class="badge bg-warning text-dark">
                            Submitted
                        </span>

                    @elseif($shareSubscription->status === 'Resubmitted')

                        <span class="badge bg-warning text-dark">
                            Resubmitted
                        </span>

                    @else

                        <span class="badge bg-secondary">
                            {{ ucfirst($shareSubscription->status) }}
                        </span>

                    @endif
                </div>

                {{-- EDIT BUTTON: RETURNED ONLY --}}
                @if($shareSubscription->status === 'Returned')

                    <a href="{{ route('user.share-subscription.edit', $shareSubscription->share_subscription_id) }}"
                       class="btn btn-warning">

                        <i class="bi bi-pencil-square me-1"></i>
                        Edit Payment

                    </a>

                @endif

            </div>

        </div>

    </div>


    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <h5 class="mb-0">
                <i class="bi bi-wallet2 me-2"></i>
                Payment Information
            </h5>

        </div>


        <div class="card-body p-4">

            {{-- APPLICANT INFORMATION --}}
            <h6 class="fw-bold text-success mb-3">
                Applicant Information
            </h6>

            <div class="row mb-4">

                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Applicant Name
                    </label>

                    <input type="text"
                           class="form-control bg-light"
                           value="{{ Str::title($registration->full_name) }}"
                           readonly>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Email Address
                    </label>

                    <input type="email"
                           class="form-control bg-light"
                           value="{{ $user->email }}"
                           readonly>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Registration Number
                    </label>

                    <input type="text"
                           class="form-control bg-light"
                           value="{{ $registration->registration_no }}"
                           readonly>

                </div>

            </div>


            <hr>


            {{-- PAYMENT DETAILS --}}
            <h6 class="fw-bold text-success mb-3">
                Payment Details
            </h6>

            {{-- RETURN REMARKS --}}
            @if($shareSubscription->status === 'Returned')

                <div class="alert alert-danger mb-4">

                    <h6 class="fw-bold">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        Payment Returned
                    </h6>

                    <p class="mb-0">
                        {{ $shareSubscription->return_remarks ?? 'Please review and update your payment information.' }}
                    </p>

                </div>

            @endif

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Purpose
                    </label>

                    <input type="text"
                           class="form-control bg-light"
                           value="Share Subscription"
                           readonly>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Declared Amount (₱)
                    </label>

                    <input type="text"
                           class="form-control bg-light"
                           value="{{ number_format($shareSubscription->declared_amount, 2) }}"
                           readonly>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Payment Channel
                    </label>

                    <input type="text"
                           class="form-control bg-light"
                           value="{{ $shareSubscription->payment_channel }}"
                           readonly>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Reference Number
                    </label>

                    <input type="text"
                           class="form-control bg-light"
                           value="{{ $shareSubscription->transaction_ref_no }}"
                           readonly>

                </div>


                {{-- PROOF OF PAYMENT --}}
                <div class="col-12 mb-3">

                    <label class="form-label fw-semibold">
                        Proof of Payment
                    </label>

                    <div class="border rounded p-3 bg-light">

                        @if($shareSubscription->proof_of_payment)

                            @php
                                $filePath = $shareSubscription->proof_of_payment;
                                $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                            @endphp

                            @if(in_array($extension, ['jpg', 'jpeg', 'png']))

                                <div class="text-center">

                                    <img src="{{ asset('storage/' . $filePath) }}"
                                         alt="Proof of Payment"
                                         class="img-fluid rounded"
                                         style="max-height: 400px;">

                                </div>

                            @elseif($extension === 'pdf')

                                <div class="d-flex align-items-center gap-2">

                                    <i class="bi bi-file-earmark-pdf text-danger fs-3"></i>

                                    <div>
                                        <!-- <div class="fw-semibold">
                                            PDF Proof of Payment
                                        </div> -->

                                        <a href="{{ asset('storage/' . $filePath) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-danger mt-1">

                                            <i class="bi bi-eye me-1"></i>
                                            View PDF

                                        </a>
                                    </div>

                                </div>

                            @endif

                        @else

                            <span class="text-muted">
                                No proof of payment uploaded.
                            </span>

                        @endif

                    </div>

                </div>

            </div>


            <hr>


            {{-- SUBMISSION INFORMATION --}}
            <h6 class="fw-bold text-success mb-3">
                Submission Information
            </h6>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Date Submitted
                    </label>

                    <input type="text"
                           class="form-control bg-light"
                           value="{{ $shareSubscription->created_at?->format('F d, Y h:i A') }}"
                           readonly>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Last Updated
                    </label>

                    <input type="text"
                           class="form-control bg-light"
                           value="{{ $shareSubscription->updated_at?->format('F d, Y h:i A') }}"
                           readonly>

                </div>

            </div>


            <hr>


            <div class="d-flex justify-content-end">

                <a href="{{ route('user.user-share-subscriptions') }}"
                   class="btn btn-outline-secondary">

                    <i class="bi bi-arrow-left me-1"></i>
                    Back to Share Subscriptions

                </a>

            </div>

        </div>

    </div>

</div>

@endsection