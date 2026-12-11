@extends('layouts.app')

@section('title', 'Share Subscription Review')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="card border-0 shadow-sm heading-card mb-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <h3 class="fw-bold mb-1" style="color: #00441b;">
                        <i class="bi bi-receipt me-2"></i>
                        Share Subscription Payment Review
                    </h3>

                    <p class="text-muted mb-0">
                        Review the applicant's payment information and uploaded proof.
                    </p>
                </div>

                <a href="{{ route('treasurer.share-subscriptions.list-of-share-subscriptions') }}"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Back to Share Subscriptions
                </a>

            </div>

        </div>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Please check the following:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- PAYMENT STATUS --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <!-- <div>
                    <small class="text-muted">Share Subscription Reference No.</small>

                    <h5 class="fw-bold mb-0">
                        #{{ $shareSubscription->transaction_ref_no }}
                    </h5>
                </div> -->

                <div>
                    <h4 class="text-muted d-block mb-1 fw-bold">
                        Current Payment Status
                    </h4>

                    <span class="badge px-3 py-2 fw-bold {{ $statusClasses[$status] ?? 'bg-secondary' }}">
                        {{ $statusLabels[$status] ?? ucfirst($status) }}
                    </span>
                </div>

            </div>

        </div>
    </div>

    <div class="row g-4">

        {{-- LEFT COLUMN --}}
        <div class="col-lg-7">

            {{-- APPLICANT INFORMATION --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white p-3">
                    <h5 class="fw-bold mb-0" style="color: #00441b;">
                        <i class="bi bi-person-circle me-2"></i>
                        Applicant Information
                    </h5>
                </div>

                <div class="card-body p-4">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <small class="text-muted">Full Name</small>
                            <div class="fw-semibold">{{ $applicantName }}</div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Email Address</small>
                            <div class="fw-semibold">
                                {{ $registration?->email ?? $user?->email ?? 'N/A' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Registration Number</small>
                            <div class="fw-semibold">
                                {{ $registration?->registration_no ?? 'N/A' }}
                            </div>
                        </div>

                        <!-- <div class="col-md-6">
                            <small class="text-muted">Registration Status</small>

                            <div>
                                <span class="badge {{ strtolower($registrationStatus) === 'approved' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ $registrationStatus }}
                                </span>
                            </div>
                        </div> -->

                        <div class="col-md-6">
                            <small class="text-muted">Membership Classification</small>

                            <div>
                                <span class="badge bg-success">
                                    {{ $membershipType }}
                                </span>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- PAYMENT INFORMATION --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white p-3">
                    <h5 class="fw-bold mb-0" style="color: #00441b;">
                        <i class="bi bi-credit-card me-2"></i>
                        Payment Information
                    </h5>
                </div>

                <div class="card-body p-4">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <small class="text-muted">Payment Purpose</small>
                            <div class="fw-semibold">
                                {{ $shareSubscription->payment_purpose ?? 'Share Subscription' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Declared Amount</small>

                            <h4 class="fw-bold text-success mb-0">
                                ₱{{ number_format((float) $shareSubscription->declared_amount, 2) }}
                            </h4>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Payment Channel</small>
                            <div class="fw-semibold">
                                {{ $shareSubscription->payment_channel }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Transaction Reference Number</small>
                            <div class="fw-semibold">
                                {{ $shareSubscription->transaction_ref_no }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Date Submitted</small>
                            <div class="fw-semibold">
                                {{ $shareSubscription->created_at
                                    ? $shareSubscription->created_at->format('F d, Y h:i A')
                                    : 'N/A' }}
                            </div>
                        </div>

                        <!-- <div class="col-md-6">
                            <small class="text-muted">Payment Status</small>
                            <div class="fw-semibold">
                                {{ $statusLabels[$status] ?? ucfirst($status) }}
                            </div>
                        </div> -->

                    </div>

                </div>
            </div>

            {{-- ADMIN REMARKS --}}
            @if($shareSubscription->admin_remarks)

                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white p-3">
                        <h5 class="fw-bold mb-0" style="color: #00441b;">
                            <i class="bi bi-chat-left-text me-2"></i>
                            Admin Remarks
                        </h5>
                    </div>

                    <div class="card-body p-4">
                        <p class="mb-0">
                            {{ $shareSubscription->admin_remarks }}
                        </p>
                    </div>

                </div>

            @endif

            {{-- SHARE SUBSCRIPTION REVIEW HISTORY --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white p-3">

                    <h5 class="fw-bold mb-0" style="color: #00441b;">

                        <i class="bi bi-clock-history me-2"></i>
                        Share Subscription Review History

                    </h5>

                </div>


                <div class="card-body p-4">

                    @if($shareSubscription->reviews->isNotEmpty())

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead class="table-light">

                                    <tr>
                                        <th>#</th>
                                        <th>Reviewed By</th>
                                        <th>Decision</th>
                                        <th>Remarks</th>
                                        <th>Date Reviewed</th>
                                    </tr>

                                </thead>


                                <tbody>

                                    @foreach($shareSubscription->reviews as $review)

                                        <tr>

                                            {{-- NUMBER --}}
                                            <td>
                                                {{ $loop->iteration }}
                                            </td>


                                            {{-- REVIEWER --}}
                                            <td>

                                                <div class="fw-semibold">

                                                    {{ $review->reviewer?->name
                                                        ?? $review->reviewer?->email
                                                        ?? 'N/A' }}

                                                </div>

                                            </td>


                                            {{-- DECISION --}}
                                            <td>

                                                @if($review->decision === 'Verified')

                                                    <span class="badge bg-success">

                                                        <i class="bi bi-check-circle me-1"></i>
                                                        Verified

                                                    </span>

                                                @elseif($review->decision === 'Rejected')

                                                    <span class="badge bg-danger">

                                                        <i class="bi bi-x-circle me-1"></i>
                                                        Rejected

                                                    </span>

                                                @else

                                                    <span class="badge bg-secondary">
                                                        {{ $review->decision }}
                                                    </span>

                                                @endif

                                            </td>


                                            {{-- REMARKS --}}
                                            <td style="min-width: 200px;">

                                                {{ $review->remarks ?? 'No remarks provided.' }}

                                            </td>


                                            {{-- DATE --}}
                                            <td style="min-width: 150px;">

                                                {{ $review->reviewed_at
                                                    ? $review->reviewed_at->format('M d, Y h:i A')
                                                    : 'N/A' }}

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="text-center py-4">

                            <i class="bi bi-clock-history display-5 text-muted"></i>

                            <h6 class="fw-bold mt-3">
                                No Review History
                            </h6>

                            <p class="text-muted small mb-0">
                                No review activity has been recorded for this Share Subscription payment.
                            </p>

                        </div>

                    @endif

                </div>

            </div>

            {{-- VERIFICATION INFORMATION --}}
            @if($shareSubscription->status === 'Verified')

                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white p-3">
                        <h5 class="fw-bold mb-0" style="color: #00441b;">
                            <i class="bi bi-patch-check me-2"></i>
                            Verification Information
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <div class="mb-2">
                            <small class="text-muted">Verified By</small>
                            <div class="fw-semibold">
                                {{ $shareSubscription->verifier?->name
                                    ?? $shareSubscription->verifier?->email
                                    ?? 'N/A' }}
                            </div>
                        </div>

                        <div>
                            <small class="text-muted">Verified At</small>
                            <div class="fw-semibold">
                                {{ $shareSubscription->verified_at
                                    ? $shareSubscription->verified_at->format('F d, Y h:i A')
                                    : 'N/A' }}
                            </div>
                        </div>

                    </div>

                </div>

            @endif

        </div>

        {{-- RIGHT COLUMN --}}
        <div class="col-lg-5">

            {{-- PROOF OF PAYMENT --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white p-3">
                    <h5 class="fw-bold mb-0" style="color: #00441b;">
                        <i class="bi bi-file-earmark-image me-2"></i>
                        Uploaded Proof of Payment
                    </h5>
                </div>

                <div class="card-body p-4">

                    @if($shareSubscription->proof_of_payment)

                        <div class="text-center p-4 rounded mb-3"
                             style="background: #f8f9fa;">

                            <i class="bi bi-file-earmark-check display-3 text-success"></i>

                            <h6 class="fw-bold mt-3 mb-1">
                                Payment Proof Uploaded
                            </h6>

                            <p class="text-muted small mb-0">
                                View or download the submitted proof below.
                            </p>

                        </div>

                        <div class="d-grid gap-2">

                            <a href="{{ route('treasurer.share-subscriptions.proof', $shareSubscription->share_subscription_id) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-outline-success">

                                <i class="bi bi-eye me-2"></i>
                                View Proof

                            </a>

                            <a href="{{ route('treasurer.share-subscriptions.download', $shareSubscription->share_subscription_id) }}"
                               class="btn btn-outline-secondary">

                                <i class="bi bi-download me-2"></i>
                                Download Proof

                            </a>

                        </div>

                    @else

                        <div class="text-center py-4">
                            <i class="bi bi-file-earmark-x display-3 text-danger"></i>

                            <h6 class="fw-bold mt-3">
                                No Proof Uploaded
                            </h6>

                            <p class="text-muted small mb-0">
                                No proof of payment is available.
                            </p>
                        </div>

                    @endif

                </div>
            </div>

            {{-- PAYMENT VALIDATION --}}
            @if($status === 'submitted')

                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white p-3">
                        <h5 class="fw-bold mb-0" style="color: #00441b;">
                            <i class="bi bi-clipboard-check me-2"></i>
                            Payment Validation
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <p class="text-muted small">
                            Review the applicant's payment details and uploaded proof before making a decision.
                        </p>

                        {{-- APPROVE --}}
                        <button type="button"
                                class="btn btn-success w-100 mb-3"
                                data-bs-toggle="modal"
                                data-bs-target="#approvePaymentModal"
                                {{ $shareSubscription->proof_of_payment ? '' : 'disabled' }}>

                            <i class="bi bi-check-circle me-1"></i>
                            Approve Payment

                        </button>

                        <button type="button"
                            class="btn btn-warning  w-100 mb-3"
                            data-bs-toggle="modal"
                            data-bs-target="#returnPaymentModal">
                            <i class="bi bi-arrow-return-left me-1"></i>
                            Return Payment
                        </button>

                        {{-- REJECT --}}
                        <button type="button"
                                class="btn btn-danger w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#rejectPaymentModal">

                            <i class="bi bi-x-circle me-1"></i>
                            Reject Payment

                        </button>

                    </div>
                </div>

                {{-- APPROVE MODAL --}}
                <div class="modal fade"
                     id="approvePaymentModal"
                     tabindex="-1"
                     aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered">

                        <div class="modal-content border-0 shadow">

                            <form method="POST"
                                  action="{{ route('treasurer.share-subscriptions.approve', $shareSubscription->share_subscription_id) }}">

                                @csrf

                                <div class="modal-header bg-success text-white">

                                    <h5 class="modal-title fw-bold">
                                        <i class="bi bi-check-circle me-2"></i>
                                        Confirm Payment Approval
                                    </h5>

                                    <button type="button"
                                            class="btn-close btn-close-white"
                                            data-bs-dismiss="modal"></button>

                                </div>

                                <div class="modal-body p-4">

                                    <div class="text-center mb-3">
                                        <i class="bi bi-check-circle-fill text-success"
                                           style="font-size: 3.5rem;"></i>
                                    </div>

                                    <h6 class="text-center fw-bold">
                                        Are you sure you want to approve this payment?
                                    </h6>

                                    <p class="text-muted text-center small mb-0">
                                        This action will mark the Share Subscription payment as verified.
                                    </p>

                                </div>

                                <div class="modal-footer">

                                    <button type="button"
                                            class="btn btn-outline-secondary"
                                            data-bs-dismiss="modal">
                                        Cancel
                                    </button>

                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Yes, Approve Payment
                                    </button>

                                </div>

                            </form>

                        </div>
                    </div>
                </div>

                {{-- ==========================================
                    RETURN SHARE SUBSCRIPTION MODAL
                ========================================== --}}
                <div class="modal fade" id="returnPaymentModal" tabindex="-1"
                    aria-labelledby="returnPaymentModalLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered">

                        <div class="modal-content border-0 shadow">

                            <form method="POST"
                                action="{{ route('treasurer.share-subscriptions.return', $shareSubscription->share_subscription_id) }}">

                                @csrf

                                <div class="modal-header bg-warning">

                                    <h5 class="modal-title fw-bold" id="returnPaymentModalLabel">
                                        <i class="bi bi-arrow-return-left me-2"></i>
                                        Return Share Subscription Payment
                                    </h5>

                                    <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"
                                        aria-label="Close"></button>

                                </div>

                                <div class="modal-body p-4">

                                    <div class="text-center mb-3">
                                        <i class="bi bi-exclamation-triangle-fill text-warning"
                                            style="font-size: 3.5rem;"></i>
                                    </div>

                                    <h6 class="text-center fw-bold">
                                        Are you sure you want to return this payment?
                                    </h6>

                                    <p class="text-muted text-center small">
                                        The applicant will be required to correct or resubmit
                                        their share subscription proof of payment.
                                    </p>

                                    <label class="form-label fw-semibold mt-3">
                                        Return Remarks <span class="text-danger">*</span>
                                    </label>

                                    <textarea name="remarks"
                                        class="form-control"
                                        rows="3"
                                        minlength="5"
                                        maxlength="1000"
                                        placeholder="Explain what needs to be corrected..."
                                        required>{{ old('remarks') }}</textarea>

                                    <small class="text-muted">
                                        Minimum 5 characters. Maximum 1,000 characters.
                                    </small>

                                </div>

                                <div class="modal-footer">

                                    <button type="button"
                                        class="btn btn-outline-secondary"
                                        data-bs-dismiss="modal">
                                        Cancel
                                    </button>

                                    <button type="submit" class="btn btn-warning">
                                        <i class="bi bi-arrow-return-left me-1"></i>
                                        Yes, Return Payment
                                    </button>

                                </div>

                            </form>

                        </div>
                    </div>
                </div>
                
                {{-- REJECT MODAL --}}
                <div class="modal fade"
                     id="rejectPaymentModal"
                     tabindex="-1"
                     aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered">

                        <div class="modal-content border-0 shadow">

                            <form method="POST"
                                  action="{{ route('treasurer.share-subscriptions.reject', $shareSubscription->share_subscription_id) }}">

                                @csrf

                                <div class="modal-header bg-danger text-white">

                                    <h5 class="modal-title fw-bold">
                                        <i class="bi bi-x-circle me-2"></i>
                                        Confirm Payment Rejection
                                    </h5>

                                    <button type="button"
                                            class="btn-close btn-close-white"
                                            data-bs-dismiss="modal"></button>

                                </div>

                                <div class="modal-body p-4">

                                    <div class="text-center mb-3">
                                        <i class="bi bi-x-circle-fill text-danger"
                                           style="font-size: 3.5rem;"></i>
                                    </div>

                                    <h6 class="text-center fw-bold">
                                        Are you sure you want to reject this payment?
                                    </h6>

                                    <p class="text-danger text-center small">
                                        Please provide the reason for rejection.
                                    </p>

                                    <label class="form-label fw-semibold mt-3">
                                        Rejection Remarks <span class="text-danger">*</span>
                                    </label>

                                    <textarea name="remarks"
                                              class="form-control"
                                              rows="3"
                                              minlength="5"
                                              maxlength="1000"
                                              placeholder="Provide the reason for rejecting this payment..."
                                              required>{{ old('remarks') }}</textarea>

                                    <small class="text-muted">
                                        Minimum 5 characters. Maximum 1,000 characters.
                                    </small>

                                </div>

                                <div class="modal-footer">

                                    <button type="button"
                                            class="btn btn-outline-secondary"
                                            data-bs-dismiss="modal">
                                        Cancel
                                    </button>

                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-x-circle me-1"></i>
                                        Yes, Reject Payment
                                    </button>

                                </div>

                            </form>

                        </div>
                    </div>
                </div>

            @else

                {{-- ALREADY REVIEWED --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-body p-4 text-center">

                        <i class="bi bi-info-circle display-5 text-secondary"></i>

                        <h6 class="fw-bold mt-3">
                            Payment Already Reviewed
                        </h6>

                        <p class="text-muted small mb-0">
                            This payment is no longer pending and cannot be reviewed again.
                        </p>

                    </div>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection