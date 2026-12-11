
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
                                            <span class="badge bg-success">
                                                <i class="bi bi-clock me-1"></i>
                                                Submitted
                                            </span>

                                        @elseif($payment->status === 'Returned')
                                            <span class="badge bg-warning text-dark">
                                                <i class="bi bi-clock me-1"></i>
                                                Returned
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
                                        <a href="{{ route('user.share-subscription.show', $payment->share_subscription_id) }}"
                                            class="btn btn-sm btn-outline-primary"
                                            title="View Payment">
                                                <i class="bi bi-eye"></i>
                                        </a>
                                    </td>

                                </tr>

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