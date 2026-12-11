@extends('layouts.app')

@section('title', 'Share Subscription Management')

@section('content')

<div class="container-fluid py-5">

    {{-- HEADER --}}
    <div class="mb-4">
        <h2 class="fw-bold" style="color: #00441b;">
            Share Subscription Management
        </h2>

        <p class="text-muted">
            Manage, review, and validate Share Subscription payment submissions.
        </p>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- STATUS TABS --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white pt-3">

            <ul class="nav nav-tabs card-header-tabs">

                @foreach($statuses as $tab)

                    <li class="nav-item">

                        <a href="{{ route('treasurer.share-subscriptions.list-of-share-subscriptions', ['status' => $tab]) }}"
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

        <div class="card-body">

            {{-- SEARCH --}}
            <form method="GET"
                  action="{{ route('treasurer.share-subscriptions.list-of-share-subscriptions') }}"
                  class="row g-2 mb-4">

                <input type="hidden" name="status" value="{{ $status }}">

                <div class="col-md-8">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           class="form-control"
                           placeholder="Search applicant, registration no., email, or transaction reference...">
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>
                </div>

                <div class="col-md-2">
                    <a href="{{ route('treasurer.share-subscriptions.list-of-share-subscriptions', ['status' => $status]) }}"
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
                            <th>Applicant Information</th>
                            <th>Payment Purpose</th>
                            <th>Amount</th>
                            <th>Payment Channel</th>
                            <th>Date Submitted</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($shareSubscriptions as $subscription)

                            @php
                                $registration = $subscription->registration
                                    ?? $subscription->user?->registration;

                                $applicantName = $registration
                                    ? ucwords(strtolower(
                                        collect([
                                            $registration->first_name,
                                            $registration->middle_name,
                                            $registration->family_name,
                                            $registration->suffix,
                                        ])->filter(fn($value) => filled($value))->implode(' ')
                                    ))
                                    : 'N/A';

                                $paymentStatus = strtolower($subscription->status ?? '');

                                $badgeColors = [
                                    'pending' => 'bg-warning text-dark',
                                    'verified' => 'bg-success',
                                    'rejected' => 'bg-danger',
                                ];
                            @endphp

                            <tr>

                                <td>
                                    {{ $shareSubscriptions->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $applicantName }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $subscription->user?->email ?? 'No email available' }}
                                    </small>

                                    <!-- @if($registration?->registration_no)
                                        <br>
                                        <small class="text-muted">
                                            {{ $registration->registration_no }}
                                        </small>
                                    @endif -->
                                </td>

                                <td>
                                    {{ $subscription->payment_purpose ?? 'Share Subscription' }}
                                </td>

                                <td class="fw-semibold">
                                    ₱{{ number_format((float) $subscription->declared_amount, 2) }}
                                </td>

                                <td>
                                    {{ $subscription->payment_channel }}
                                </td>

                                <td>
                                    {{ $subscription->created_at
                                        ? $subscription->created_at->format('M d, Y h:i A')
                                        : 'N/A' }}
                                </td>

                                <td>
                                    <span class="badge {{ $badgeColors[$paymentStatus] ?? 'bg-secondary' }}">
                                        {{ ucfirst($paymentStatus ?: 'Unknown') }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('treasurer.share-subscriptions.show', $subscription->share_subscription_id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="View Payment">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">

                                    <i class="bi bi-receipt display-4"></i>

                                    <h6 class="fw-bold mt-3">
                                        No Share Subscription Records Found
                                    </h6>

                                    <p class="mb-0">
                                        There are currently no submissions under this status.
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
                    @if($shareSubscriptions->total() > 0)
                        Showing {{ $shareSubscriptions->firstItem() }}
                        to {{ $shareSubscriptions->lastItem() }}
                        of {{ $shareSubscriptions->total() }} payments
                    @else
                        Showing 0 payments
                    @endif
                </small>

                {{ $shareSubscriptions->links() }}

            </div>

        </div>
    </div>

</div>

@endsection