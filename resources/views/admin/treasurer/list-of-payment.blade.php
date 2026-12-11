@extends('layouts.app')

@section('title', 'Payment Management')

@section('content')

<div class="container py-5">

    {{-- HEADER --}}
    <div class="mb-4">
        <h2 class="heading">
            Course Payment Management
        </h2>

        <p class="text-muted">
            Manage, review, and validate member payment submissions.
        </p>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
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

    {{-- MAIN CARD --}}
    <div class="card border-0 shadow-sm">

        {{-- STATUS TABS --}}
        <div class="card-header bg-white pt-3">

            <ul class="nav nav-tabs card-header-tabs">

                @foreach($statuses as $tab)

                    <li class="nav-item">

                        <a href="{{ route('treasurer.list-of-payment', ['status' => $tab]) }}"
                           class="nav-link d-flex align-items-center gap-2
                           {{ $status === $tab ? 'active fw-bold' : '' }}">

                            {{ $tab }}

                            @if(($statusCounts[$tab] ?? 0) > 0)
                                <span class="badge rounded-pill"
                                      style="background-color: #00441b;">
                                    {{ $statusCounts[$tab] }}
                                </span>
                            @endif

                        </a>

                    </li>

                @endforeach

            </ul>

        </div>

        {{-- TABLE CONTENT --}}
        <div class="card-body">

            {{-- SEARCH --}}
            <form method="GET"
                  action="{{ route('treasurer.list-of-payment') }}"
                  class="row g-2 mb-4">

                <input type="hidden"
                       name="status"
                       value="{{ $status }}">

                <div class="col-md-8">

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           class="form-control"
                           placeholder="Search member name, email, or course...">

                </div>

                <div class="col-md-2">

                    <button type="submit"
                            class="btn btn-primary w-100">
                        Search
                    </button>

                </div>

                <div class="col-md-2">

                    <a href="{{ route('treasurer.list-of-payment', ['status' => $status]) }}"
                       class="btn btn-outline-secondary w-100">
                        Reset
                    </a>

                </div>

            </form>

            {{-- PAYMENT TABLE --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>No.</th>
                            <th>Member Information</th>
                            <th>Mandatory Course</th>
                            <th>Payment Amount</th>
                            <th>Date Submitted</th>
                            <th>Payment Status</th>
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

                                $paymentStatus = strtolower(
                                    $payment->payment_status ?? ''
                                );

                                $badgeColors = [
                                    'submitted' => 'bg-warning text-dark',
                                    'resubmitted' => 'bg-primary',
                                    'approved' => 'bg-success',
                                    'returned' => 'bg-info text-dark',
                                    'rejected' => 'bg-danger',
                                ];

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
                                    <span class="badge {{ $badgeColors[$paymentStatus] ?? 'bg-secondary' }}">
                                        {{ ucfirst($paymentStatus ?: 'Unknown') }}
                                    </span>
                                </td>

                                {{-- ACTION --}}
                                <td class="text-center">

                                    <a href="{{ route('treasurer.payments.show', $payment->id) }}"
                                       class="btn btn-sm btn-outline-primary">

                                        <i class="bi bi-eye"></i>

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7"
                                    class="text-center text-muted py-5">

                                    <i class="bi bi-receipt display-4"></i>

                                    <h6 class="fw-bold mt-3">
                                        No Payment Records Found
                                    </h6>

                                    <p class="mb-0">
                                        There are currently no payment submissions under this status.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">

                <small class="text-muted">
                    @if($payments->total() > 0)
                        Showing {{ $payments->firstItem() }} to
                        {{ $payments->lastItem() }} of
                        {{ $payments->total() }} payments
                    @else
                        Showing 0 payments
                    @endif
                </small>

                {{ $payments->appends(request()->query())->links() }}

            </div>

        </div>

    </div>

</div>

@endsection