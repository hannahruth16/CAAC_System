
@extends('layouts.app')

@section('title', 'Review Payment')

@section('content')

<div class="container-fluid py-4">

    <br>
    {{-- PAGE HEADER --}}
    <div  class="card border-0 shadow-sm heading-card mb-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <h3 class="fw-bold mb-1" style="color: #00441b;">
                        <i class="bi bi-receipt me-2"></i>
                        Payment Review
                    </h3>

                    <p class="text-muted mb-0">
                        Review the applicant's payment information and uploaded proof of payment.
                    </p>
                </div>

                <a href="{{ route('treasurer.list-of-payment') }}"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Back to List of Payments
                </a>

            </div>

        </div>
    </div>

    {{-- ALERT MESSAGES --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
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

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- PAYMENT STATUS --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <small class="text-muted">Payment Reference No.</small>

                    <h5 class="fw-bold mb-0">
                        #{{ $payment->reference_number ?? $payment->id }}
                    </h5>
                </div>

                <div>
                    <small class="text-muted d-block mb-1">
                        Current Payment Status
                    </small>

                    <span class="badge px-3 py-2 {{ $statusClasses[$status] ?? 'bg-secondary' }}">
                        {{ $statusLabels[$status] ?? ucfirst($status) }}
                    </span>
                </div>

            </div>

        </div>
    </div>


    <div class="row g-4">

        {{-- LEFT COLUMN: APPLICANT AND PAYMENT INFORMATION --}}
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

                            <div class="fw-semibold">
                                {{ $applicantName }}
                            </div>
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


            {{-- COURSE INFORMATION --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white p-3">
                    <h5 class="fw-bold mb-0" style="color: #00441b;">
                        <i class="bi bi-book me-2"></i>
                        Mandatory Course Information
                    </h5>
                </div>

                <div class="card-body p-4">

                    <div class="mb-3">
                        <small class="text-muted">Course Name</small>

                        <div class="fw-semibold">
                            {{ $courseName }}
                        </div>
                    </div>

                    <div>
                        <small class="text-muted">Course Code</small>

                        <div class="fw-semibold">
                            {{ $payment->userCourse?->course?->course_code ?? 'N/A' }}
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
                            <small class="text-muted">Payment Amount</small>

                            <h4 class="fw-bold text-success mb-0">
                                ₱{{ number_format((float) $payment->amount, 2) }}
                            </h4>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Date Submitted</small>

                            <div class="fw-semibold">
                                {{ $payment->submitted_at
                                    ? \Carbon\Carbon::parse($payment->submitted_at)->format('F d, Y h:i A')
                                    : 'N/A' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Payment Status</small>

                            <div class="fw-semibold">
                                {{ $statusLabels[$status] ?? ucfirst($status) }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Payment Reference No.</small>

                            <div class="fw-semibold">
                                #{{ $payment->reference_number ?? $payment->id }}
                            </div>
                        </div>

                    </div>

                </div>
            </div>


            {{-- PREVIOUS REVIEW REMARKS --}}
            @if($latestReview)

                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white p-3">
                        <h5 class="fw-bold mb-0" style="color: #00441b;">
                            <i class="bi bi-chat-left-text me-2"></i>
                            Latest Review Remarks
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <div class="mb-2">
                            <span class="badge bg-secondary">
                                {{ ucfirst($latestReview->decision) }}
                            </span>
                        </div>

                        <p class="mb-2">
                            {{ $latestReview->remarks ?: 'No remarks provided.' }}
                        </p>

                        <small class="text-muted">
                            Date:

                            {{ $latestReview->reviewed_at
                                ? \Carbon\Carbon::parse($latestReview->reviewed_at)->format('F d, Y h:i A')
                                : 'N/A' }}
                        </small>

                    </div>
                </div>

            @endif

        </div>


        {{-- RIGHT COLUMN: RECEIPT AND VALIDATION --}}
        <div class="col-lg-5">

            {{-- UPLOADED RECEIPT --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white p-3">
                    <h5 class="fw-bold mb-0" style="color: #00441b;">
                        <i class="bi bi-file-earmark-image me-2"></i>
                        Uploaded Proof of Payment
                    </h5>
                </div>

                <div class="card-body p-4">

                    @if($payment->proof_of_payment)

                        <div class="text-center p-4 rounded mb-3"
                             style="background: #f8f9fa;">

                            <i class="bi bi-file-earmark-check display-3 text-success"></i>

                            <h6 class="fw-bold mt-3 mb-1">
                                Payment Receipt Uploaded
                            </h6>

                            <p class="text-muted small mb-0">
                                View or download the submitted receipt below.
                            </p>

                        </div>

                        <div class="d-grid gap-2">

                            {{-- VIEW RECEIPT --}}
                            <a href="{{ route('treasurer.payments.receipt', $payment->id) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-outline-success">

                                <i class="bi bi-eye me-2"></i>
                                View Receipt

                            </a>

                            {{-- DOWNLOAD RECEIPT --}}
                            <a href="{{ route('treasurer.payments.download', $payment->id) }}"
                               class="btn btn-outline-secondary">

                                <i class="bi bi-download me-2"></i>
                                Download Receipt

                            </a>

                        </div>

                    @else

                        <div class="text-center py-4">

                            <i class="bi bi-file-earmark-x display-3 text-danger"></i>

                            <h6 class="fw-bold mt-3">
                                No Receipt Uploaded
                            </h6>

                            <p class="text-muted small mb-0">
                                No proof of payment is available for this submission.
                            </p>

                        </div>

                    @endif

                </div>
            </div>


            {{-- TREASURER VALIDATION --}}
            @if($status === 'submitted' || $status === 'resubmitted')

                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white p-3">
                        <h5 class="fw-bold mb-0" style="color: #00441b;">
                            <i class="bi bi-clipboard-check me-2"></i>
                            Payment Validation
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <p class="text-muted small">
                            Review the applicant's payment information and uploaded receipt before making a decision.
                        </p>


                        {{-- PAYMENT ACTIONS --}}
                        <div class="card border-0 shadow-sm mb-4">

                            <div class="card-header bg-white py-3">
                                <h5 class="fw-bold mb-0">
                                    <i class="bi bi-gear text-primary me-2"></i>
                                    Payment Actions
                                </h5>
                            </div>

                            <div class="card-body p-4">

                                <p class="text-muted small mb-4">
                                    Select an action to process this payment.
                                </p>

                                {{-- APPROVE BUTTON --}}
                                <button type="button"
                                        class="btn btn-success w-100 mb-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#approvePaymentModal"
                                        {{ $payment->proof_of_payment ? '' : 'disabled' }}>

                                    <i class="bi bi-check-circle me-1"></i>
                                    Approve Payment

                                </button>

                                {{-- RETURN BUTTON --}}
                                <button type="button"
                                        class="btn btn-warning w-100 mb-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#returnPaymentModal">

                                    <i class="bi bi-arrow-return-left me-1"></i>
                                    Return Payment

                                </button>

                                {{-- REJECT BUTTON --}}
                                <button type="button"
                                        class="btn btn-danger w-100"
                                        data-bs-toggle="modal"
                                        data-bs-target="#rejectPaymentModal">

                                    <i class="bi bi-x-circle me-1"></i>
                                    Reject Payment

                                </button>

                            </div>
                        </div>

                    </div>
                </div>
            
                {{-- ==========================================
                    APPROVE PAYMENT MODAL
                ========================================== --}}
                <div class="modal fade" id="approvePaymentModal" tabindex="-1"
                    aria-labelledby="approvePaymentModalLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered">

                        <div class="modal-content border-0 shadow">

                            <form method="POST"
                                action="{{ route('treasurer.payments.approve', $payment->id) }}">

                                @csrf

                                <div class="modal-header bg-success text-white">

                                    <h5 class="modal-title fw-bold" id="approvePaymentModalLabel">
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

                                    <p class="text-muted text-center small">
                                        This action will confirm the applicant's payment.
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
                    RETURN PAYMENT MODAL
                ========================================== --}}
                <div class="modal fade" id="returnPaymentModal" tabindex="-1"
                    aria-labelledby="returnPaymentModalLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered">

                        <div class="modal-content border-0 shadow">

                            <form method="POST"
                                action="{{ route('treasurer.payments.return', $payment->id) }}">

                                @csrf

                                <div class="modal-header bg-warning">

                                    <h5 class="modal-title fw-bold" id="returnPaymentModalLabel">
                                        <i class="bi bi-arrow-return-left me-2"></i>
                                        Confirm Payment Return
                                    </h5>

                                    <button type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal"></button>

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
                                        their proof of payment.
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
                                            required>{{ old('admin_remarks') }}</textarea>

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

                {{-- ==========================================
                    REJECT PAYMENT MODAL
                ========================================== --}}
                <div class="modal fade" id="rejectPaymentModal" tabindex="-1"
                    aria-labelledby="rejectPaymentModalLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered">

                        <div class="modal-content border-0 shadow">

                            <form method="POST"
                                action="{{ route('treasurer.payments.reject', $payment->id) }}">

                                @csrf

                                <div class="modal-header bg-danger text-white">

                                    <h5 class="modal-title fw-bold" id="rejectPaymentModalLabel">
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
                                        Warning: This action may be final.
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

                {{-- PAYMENT ALREADY REVIEWED --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-body p-4 text-center">

                        <i class="bi bi-info-circle display-5 text-secondary"></i>

                        <h6 class="fw-bold mt-3">
                            Payment Already Reviewed
                        </h6>

                        <p class="text-muted small mb-0">
                            This payment is no longer pending and cannot be reviewed again through this page.
                        </p>

                    </div>
                </div>

            @endif

        </div>

    </div>

</div>

@endsection