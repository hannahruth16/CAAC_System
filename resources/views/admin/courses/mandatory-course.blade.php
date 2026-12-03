
@extends('layouts.app')

@section('title', 'Mandatory Courses')

@section('content')

<div class="container-fluid py-4">

    {{-- PAGE HEADER --}}
    <div class="card border-0 shadow-sm heading-card mb-4">

        <div class="card-body p-4">

            <h3 class="fw-bold mb-2" style="color: #00441b;">
                <i class="bi bi-bookmark-check me-2"></i>
                Mandatory Courses
            </h3>

            <p class="text-muted mb-0">
                View and complete the courses required by CAAC.
            </p>

        </div>

    </div>


    {{-- COURSE SUMMARY --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-muted mb-1">Total Courses</p>

                            <h3 class="fw-bold mb-0">
                                {{ $mandatory_courses->count() }}
                            </h3>
                        </div>

                        <i class="bi bi-book fs-1" style="color: #00441b;"></i>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-muted mb-1">Completed</p>

                            <h3 class="fw-bold text-success mb-0">0</h3>
                        </div>

                        <i class="bi bi-check-circle fs-1 text-success"></i>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-muted mb-1">Pending</p>

                            <h3 class="fw-bold text-warning mb-0">
                                {{ $mandatory_courses->count() }}
                            </h3>
                        </div>

                        <i class="bi bi-clock-history fs-1 text-warning"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- COURSE LIST --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-journal-bookmark me-2 text-primary"></i>
                Required Courses
            </h5>

        </div>

        <div class="card-body p-4">

            @forelse($mandatory_courses as $course)

                @php
                    $userCourse = $course->userCourses->first();
                    $payment = $userCourse?->latestPayment;
                @endphp

                @if($loop->first)
                    <div class="row g-4">
                @endif

                <div class="col-xl-4 col-md-6">

                    <div class="card border-0 shadow-sm h-100 overflow-hidden">

                        {{-- COURSE IMAGE --}}
                        @if($course->course_image)

                            <img src="{{ asset('storage/' . $course->course_image) }}"
                                 alt="{{ $course->course_name }}"
                                 class="card-img-top"
                                 style="height: 190px; object-fit: cover;">

                        @else

                            <div class="bg-light d-flex align-items-center justify-content-center"
                                 style="height: 190px;">

                                <div class="text-center text-muted">
                                    <i class="bi bi-image fs-1"></i>
                                    <p class="small mb-0">No course image</p>
                                </div>

                            </div>

                        @endif

                        {{-- COURSE DETAILS --}}
                        <div class="card-body d-flex flex-column p-4">

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">

                                <span class="badge bg-primary">
                                    {{ $course->course_code }}
                                </span>

                                <span class="badge bg-success">
                                    Mandatory
                                </span>

                            </div>

                            {{-- PAYMENT STATUS --}}
                            <div class="mb-3">

                                <small class="text-muted d-block mb-1">
                                    Payment Status
                                </small>

                                @if($course->course_amount <= 0)

                                    <span class="badge bg-info text-dark">
                                        <i class="bi bi-check-circle me-1"></i>
                                        No Payment Required
                                    </span>

                                @elseif(!$payment)

                                    <span class="badge bg-secondary">
                                        <i class="bi bi-hourglass me-1"></i>
                                        Not Yet Enrolled
                                    </span>

                                @elseif($payment->payment_status === 'pending')

                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-clock-history me-1"></i>
                                        Payment Submitted
                                    </span>
                                
                                @elseif($payment->payment_status === 'resubmitted')

                                    <span class="badge bg-info text-dark">
                                        <i class="bi bi-clock-history me-1"></i>
                                        Payment Resubmitted
                                    </span>

                                @elseif($payment->payment_status === 'verified')

                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle-fill me-1"></i>
                                        Payment Verified
                                    </span>

                                @elseif($payment->payment_status === 'returned')

                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-arrow-return-left me-1"></i>
                                        Returned - Action Required
                                    </span>

                                @elseif($payment->payment_status === 'rejected')

                                    <span class="badge bg-danger">
                                        <i class="bi bi-x-circle-fill me-1"></i>
                                        Payment Rejected
                                    </span>

                                @endif

                            </div>

                            <h5 class="fw-bold mb-2">
                                {{ $course->course_name }}
                            </h5>

                            <p class="text-muted small mb-3"
                               style="min-height: 60px;">

                                {{ Str::limit($course->course_description, 110) }}

                            </p>


                            <div class="mt-auto">

                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <small class="text-muted">
                                        <i class="bi bi-book me-1"></i>
                                        Version {{ $course->course_version }}
                                    </small>

                                    <small class="fw-semibold">
                                        @if($course->course_amount > 0)
                                            ₱{{ number_format($course->course_amount, 2) }}
                                        @else
                                            Free
                                        @endif
                                    </small>

                                </div>


                                <a href="{{ route('user.courses.view', $course->course_id) }}"
                                   class="btn btn-primary w-100">

                                    <i class="bi bi-eye me-1"></i>
                                    View Course

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

                @if($loop->last)
                    </div>
                @endif

            @empty

                <div class="text-center py-5">

                    <i class="bi bi-journal-x text-muted"
                       style="font-size: 55px;"></i>

                    <h5 class="fw-bold mt-3">
                        No Mandatory Courses Available
                    </h5>

                    <p class="text-muted mb-0">
                        There are currently no published mandatory courses.
                        Please check again later.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection
