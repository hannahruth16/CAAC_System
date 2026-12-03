
@extends('layouts.app')

@section('title', 'Treasurer Dashboard')

@section('content')

<div class="container-fluid py-4">

    <br>
    {{-- PAGE HEADER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h3 class="fw-bold mb-1" style="color: #00441b;">
                        <i class="bi bi-wallet2 me-2"></i>
                        Treasurer Dashboard
                    </h3>
                    <p class="text-muted mb-0">
                        Manage, review, and validate member payment submissions.
                    </p>
                </div>

                <span class="badge rounded-pill px-3 py-2"
                      style="background: #e8f5e9; color: #1b5e20;">
                    <i class="bi bi-shield-check me-1"></i>
                    Treasurer
                </span>
            </div>
        </div>
    </div>


    {{-- SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        {{-- PENDING --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Submitted Payments</p>
                            <h2 class="fw-bold mb-1 text-warning">
                                {{ $totalPending }}
                            </h2>
                            <small class="text-muted">Awaiting validation</small>
                        </div>

                        <div class="rounded-circle p-2"
                             style="background: #fff3cd;">
                            <i class="bi bi-hourglass-split fs-3 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RESUBMITTED --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Resubmitted Payments</p>
                            <h2 class="fw-bold mb-1 text-warning">
                                {{ $totalResubmitted }}
                            </h2>
                            <small class="text-muted">Awaiting validation</small>
                        </div>

                        <div class="rounded-circle p-2"
                             style="background: #fff3cd;">
                            <i class="bi bi-hourglass-split fs-3 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- APPROVED --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Approved Payments</p>
                            <h2 class="fw-bold mb-1 text-success">
                                {{ $totalApproved }}
                            </h2>
                            <small class="text-muted">Verified payments</small>
                        </div>

                        <div class="rounded-circle p-2"
                             style="background: #d1e7dd;">
                            <i class="bi bi-check-circle fs-3 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RETURNED --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Returned Payments</p>
                            <h2 class="fw-bold mb-1" style="color: #fd7e14;">
                                {{ $totalReturned }}
                            </h2>
                            <small class="text-muted">For correction</small>
                        </div>

                        <div class="rounded-circle p-2"
                             style="background: #fff0e0;">
                            <i class="bi bi-arrow-return-left fs-3"
                               style="color: #fd7e14;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- {{-- REJECTED --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Rejected Payments</p>
                            <h2 class="fw-bold mb-1 text-danger">
                                
                            </h2>
                            <small class="text-muted">Not accepted</small>
                        </div>

                        <div class="rounded-circle p-3"
                             style="background: #f8d7da;">
                            <i class="bi bi-x-circle fs-3 text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div> -->


    {{-- PENDING PAYMENT TABLE --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-0 p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>
                    <h5 class="fw-bold mb-1" style="color: #00441b;">
                        <i class="bi bi-receipt me-2"></i>
                        For Verification Payment Submissions
                    </h5>

                    <p class="text-muted small mb-0">
                        Review uploaded receipts and validate member payments.
                    </p>
                </div>

                <span class="badge bg-warning text-dark px-3 py-2">
                    {{ $payments->total() }} For Verification
                </span>

            </div>
        </div>


        <div class="card-body px-4">

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}

                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif


            {{-- ERROR MESSAGE --}}
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}

                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif


            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Member Information</th>
                            <th>Mandatory Course</th>
                            <th>Payment Amount</th>
                            <th>Date Submitted</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($payments as $payment)

                            @php
                                $member = $payment->userCourse?->user;

                                $memberName = $member?->name
                                    ?? trim(
                                        ($member?->first_name ?? '') . ' ' .
                                        ($member?->last_name ?? '')
                                    );

                                $course = $payment->userCourse?->course;

                                $courseName = $course?->course_name
                                    ?? $course?->name
                                    ?? $course?->title
                                    ?? 'Mandatory Course';
                            @endphp

                            <tr>

                                {{-- NUMBER --}}
                                <td>
                                    {{ $payments->firstItem() + $loop->index }}
                                </td>


                                {{-- MEMBER --}}
                                <td>
                                    @php
                                        $registration = $payment->userCourse?->user?->registration;

                                        $memberName = $registration
                                            ? ucwords(strtolower(
                                                collect([
                                                    $registration->first_name,
                                                    $registration->middle_name,
                                                    $registration->family_name,
                                                    $registration->suffix,
                                                ])->filter(fn($value) => filled($value))->implode(' ')
                                            ))
                                            : 'N/A';
                                    @endphp

                                    <div class="fw-semibold">
                                        {{ $memberName }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $payment->userCourse?->user?->email ?? 'No email available' }}
                                    </small>
                                </td>

                                {{-- COURSE --}}
                                <td>
                                    {{ $courseName }}
                                </td>


                                {{-- AMOUNT --}}
                                <td class="fw-semibold">
                                    ₱{{ number_format((float) $payment->amount, 2) }}
                                </td>


                                {{-- DATE --}}
                                <td>
                                    {{ $payment->submitted_at
                                        ? \Carbon\Carbon::parse($payment->submitted_at)->format('M d, Y h:i A')
                                        : 'N/A' }}
                                </td>


                                {{-- STATUS --}}
                                <td>
                                    @if(strtolower($payment->payment_status) === 'resubmitted')
                                        <span class="badge bg-primary">
                                            <i class="bi bi-arrow-repeat me-1"></i>
                                            Resubmitted
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-clock me-1"></i>
                                            Submitted
                                        </span>
                                    @endif
                                </td>

                                {{-- ACTION --}}
                                <td class="text-center">
                                    <a href="{{ route('treasurer.payments.show', $payment->id) }}"
                                       class="btn btn-sm btn-success px-3">

                                        <i class="bi bi-eye me-1"></i>
                                        Review

                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <i class="bi bi-receipt display-4 text-muted"></i>

                                    <h6 class="fw-bold mt-3">
                                        No Pending Payments
                                    </h6>

                                    <p class="text-muted mb-0">
                                        There are currently no payment submissions awaiting validation.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            @if($payments->hasPages())
                <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">

                    <small class="text-muted">
                        Showing {{ $payments->firstItem() }} to
                        {{ $payments->lastItem() }} of
                        {{ $payments->total() }} submissions
                    </small>

                    {{ $payments->links() }}

                </div>
            @endif

        </div>
    </div>

</div>

@endsection