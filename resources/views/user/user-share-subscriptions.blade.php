
@extends('layouts.app')

@section('title', 'Share Subscription')

@section('content')

<div class="container-fluid py-4">

    {{-- PAGE HEADER --}}
    <div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h3 class="fw-bold mb-2" style="color: #00441b;">
                Share Subscription
            </h3>

            <p class="text-muted mb-0">
                Manage and monitor your share subscription payments.
            </p>
        </div>

        <a href="{{ route('user.share-subscription.create') }}"
           class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i>
            Add Payment
        </a>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- APPLICANT INFORMATION --}}
    <div class="card border-0 shadow-sm heading-card mb-4">
        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-4">
                    <small class="text-muted">Applicant Name</small>
                    <div class="fw-semibold">
                        {{ Str::title($registration->full_name) }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Email Address</small>
                    <div class="fw-semibold">
                        {{ auth()->user()->email }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Registration Number</small>
                    <div class="fw-semibold">
                        {{ $registration->registration_no }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- PAYMENT HISTORY --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-wallet2 me-2 text-success"></i>
                Payment History
            </h5>

            <span class="badge bg-success">
                {{ $shareSubscriptions->total() }} Payment(s)
            </span>
        </div>

        <div class="card-body">

            @if($shareSubscriptions->count() > 0)

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Date Submitted</th>
                                <th>Purpose</th>
                                <th>Declared Amount</th>
                                <th>Payment Channel</th>
                                <th>Reference No.</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($shareSubscriptions as $payment)

                                <tr>

                                    <td>
                                        {{ $loop->iteration + ($shareSubscriptions->firstItem() - 1) }}
                                    </td>

                                    <td>
                                        {{ $payment->created_at->format('M d, Y') }}
                                        <small class="text-muted d-block">
                                            {{ $payment->created_at->format('h:i A') }}
                                        </small>
                                    </td>

                                    <td>
                                        {{ $payment->payment_purpose }}
                                    </td>

                                    <td class="fw-semibold">
                                        ₱{{ number_format($payment->declared_amount, 2) }}
                                    </td>

                                    <td>
                                        {{ $payment->payment_channel }}
                                    </td>

                                    <td>
                                        {{ $payment->transaction_ref_no }}
                                    </td>

                                    <td>
                                        @if($payment->status === 'Submitted')
                                            <span class="badge bg-warning text-dark">
                                                <i class="bi bi-clock me-1"></i>
                                                Submitted
                                            </span>

                                        @elseif($payment->status === 'Resubmitted')
                                            <span class="badge bg-warning text-dark">
                                                <i class="bi bi-clock me-1"></i>
                                                Resubmitted
                                            </span>

                                        @elseif($payment->status === 'Verified')
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Verified
                                            </span>

                                        @elseif($payment->status === 'Rejected')
                                            <span class="badge bg-danger">
                                                <i class="bi bi-x-circle me-1"></i>
                                                Rejected
                                            </span>
                                        @endif
                                    </td>

                                    {{-- ACTION --}}
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-success"
                                                data-bs-toggle="modal"
                                                data-bs-target="#paymentModal{{ $payment->share_subscription_id }}">

                                            <i class="bi bi-eye me-1"></i>
                                            View Payment

                                        </button>
                                    </td>

                                </tr>

                                {{-- PAYMENT DETAILS MODAL --}}
                                <div class="modal fade"
                                     id="paymentModal{{ $payment->share_subscription_id }}"
                                     tabindex="-1"
                                     aria-hidden="true">

                                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

                                        <div class="modal-content border-0 shadow">

                                            {{-- MODAL HEADER --}}
                                            <div class="modal-header text-white"
                                                 style="background-color: #00441b;">

                                                <div>
                                                    <h5 class="modal-title fw-bold">
                                                        <i class="bi bi-receipt me-2"></i>
                                                        Share Subscription Payment
                                                    </h5>

                                                    <small>
                                                        Payment ID: #{{ $payment->share_subscription_id }}
                                                    </small>
                                                </div>

                                                <button type="button"
                                                        class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal">
                                                </button>

                                            </div>

                                            {{-- MODAL BODY --}}
                                            <div class="modal-body p-4">

                                                {{-- APPLICANT INFORMATION --}}
                                                <h6 class="fw-bold text-success mb-3">
                                                    Applicant Information
                                                </h6>

                                                <div class="row g-3 mb-4">

                                                    <div class="col-md-6">
                                                        <small class="text-muted">Applicant Name</small>
                                                        <div class="fw-semibold">
                                                            {{ Str::title($registration->full_name) }}
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <small class="text-muted">Email Address</small>
                                                        <div class="fw-semibold">
                                                            {{ auth()->user()->email }}
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <small class="text-muted">Registration Number</small>
                                                        <div class="fw-semibold">
                                                            {{ $registration->registration_no }}
                                                        </div>
                                                    </div>

                                                </div>

                                                <hr>

                                                {{-- PAYMENT INFORMATION --}}
                                                <h6 class="fw-bold text-success mb-3">
                                                    Payment Information
                                                </h6>

                                                <div class="row g-3 mb-4">

                                                    <div class="col-md-6">
                                                        <small class="text-muted">Purpose</small>
                                                        <div class="fw-semibold">
                                                            {{ $payment->payment_purpose }}
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <small class="text-muted">Declared Amount</small>
                                                        <div class="fw-bold text-success">
                                                            ₱{{ number_format($payment->declared_amount, 2) }}
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <small class="text-muted">Payment Channel</small>
                                                        <div class="fw-semibold">
                                                            {{ $payment->payment_channel }}
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <small class="text-muted">Reference Number</small>
                                                        <div class="fw-semibold">
                                                            {{ $payment->transaction_ref_no }}
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <small class="text-muted">Date Submitted</small>
                                                        <div class="fw-semibold">
                                                            {{ $payment->created_at->format('F d, Y h:i A') }}
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <small class="text-muted">Payment Status</small>
                                                        <div>
                                                            @if($payment->status === 'Pending')
                                                                <span class="badge bg-warning text-dark">Pending</span>
                                                            @elseif($payment->status === 'Verified')
                                                                <span class="badge bg-success">Verified</span>
                                                            @elseif($payment->status === 'Rejected')
                                                                <span class="badge bg-danger">Rejected</span>
                                                            @endif
                                                        </div>
                                                    </div>

                                                </div>

                                                {{-- ADMIN REMARKS --}}
                                                @if($payment->admin_remarks)
                                                    <div class="alert alert-light border mb-4">
                                                        <h6 class="fw-bold mb-2">
                                                            <i class="bi bi-chat-left-text me-1"></i>
                                                            Admin Remarks
                                                        </h6>

                                                        {{ $payment->admin_remarks }}
                                                    </div>
                                                @endif

                                                <hr>

                                                {{-- PROOF OF PAYMENT --}}
                                                <h6 class="fw-bold text-success mb-3">
                                                    <i class="bi bi-file-earmark-image me-1"></i>
                                                    Proof of Payment
                                                </h6>

                                                <div class="border rounded p-3 text-center bg-light">

                                                    <div class="d-flex justify-content-center gap-2 flex-wrap">

                                                        {{-- VIEW RECEIPT --}}
                                                        <a href="{{ route('user.share-subscription.proof', $payment->share_subscription_id) }}"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="btn btn-outline-success">

                                                            <i class="bi bi-eye me-2"></i>
                                                            View Proof

                                                        </a>

                                                        {{-- DOWNLOAD RECEIPT --}}
                                                        <a href="{{ route('user.share-subscription.download', $payment->share_subscription_id) }}"
                                                        class="btn btn-outline-secondary">

                                                            <i class="bi bi-download me-2"></i>
                                                            Download Proof

                                                        </a>

                                                    </div>

                                                </div>
                                            </div>

                                            {{-- MODAL FOOTER --}}
                                            <div class="modal-footer bg-light">

                                                <button type="button"
                                                        class="btn btn-secondary"
                                                        data-bs-dismiss="modal">
                                                    Close
                                                </button>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="mt-3">
                    {{ $shareSubscriptions->links() }}
                </div>

            @else

                <div class="text-center py-5">

                    <i class="bi bi-wallet2 display-4 text-muted"></i>

                    <h5 class="mt-3 fw-bold">
                        No Payment Records Yet
                    </h5>

                    <p class="text-muted">
                        You haven't submitted any Share Subscription payments.
                    </p>

                    <a href="{{ route('user.share-subscription.create') }}"
                       class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i>
                        Submit Your First Payment
                    </a>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection