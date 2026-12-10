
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

        {{-- TOTAL COURSES --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Courses</p>
                            <h3 class="fw-bold mb-0">
                                {{ $totalCourses }}
                            </h3>
                        </div>
                        <i class="bi bi-book fs-1"
                        style="color: #00441b;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- {{-- FOR PAYMENT --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">For Payment</p>
                            <h3 class="fw-bold text-warning mb-0">
                                {{ $forPayment }}
                            </h3>
                        </div>
                        <i class="bi bi-wallet2 fs-1 text-warning"></i>
                    </div>
                </div>
            </div>
        </div> -->

        {{-- SCHEDULED/ENROLLED --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Enrolled Courses</p>
                            <h3 class="fw-bold text-success mb-0">
                                {{ $scheduledCourses }}
                            </h3>
                        </div>
                        <i class="bi bi-journal-check fs-1 text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- {{-- DONE ASSESSMENT --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Done Assessment</p>
                            <h3 class="fw-bold text-success mb-0">
                                {{ $doneAssessmentCount ?? 0 }}
                            </h3>
                        </div>
                        <i class="bi bi-patch-check fs-1 text-success"></i>
                    </div>
                </div>
            </div>
        </div> -->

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
                    $schedule = $userCourse?->latestSchedule;
                    $latestAttempt = $course->latestAttempt;
                @endphp

                @if($loop->first)
                    <div class="row g-4">
                @endif

                <div class="col-xl-12 col-md-12">
                    <div class="card border-0 shadow-sm h-100 overflow-hidden">
                        <div class="row g-0 align-item-strech">
                            <div class="col-md-4 d-flex align-items-stretch">
                            {{-- COURSE IMAGE --}}
                            @if($course->course_image)

                                <img src="{{ asset('storage/' . $course->course_image) }}"
                                    alt="{{ $course->course_name }}"
                                    class="card-img-top"
                                    style="width: 100%; height: 100%; min-height: 190px; object-fit: cover; display: block;">

                            @else

                                <div class="bg-light d-flex align-items-center justify-content-center w-100"
                                    style="min-height: 190px;">

                                    <div class="text-center text-muted">
                                        <i class="bi bi-image fs-1"></i>
                                        <p class="small mb-0">No course image</p>
                                    </div>

                                </div>

                            @endif
                        </div>

                            <div class="col-md-8">

                                {{-- COURSE DETAILS --}}
                                <div class="card-body d-flex flex-column p-4">

                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">

                                        <!-- <span class="badge bg-primary">
                                            {{ $course->course_code }}
                                        </span>

                                        <span class="badge bg-success">
                                            Mandatory
                                        </span> -->

                                        <small class="text-muted">
                                            <i class="bi bi-book me-1"></i>
                                            {{ $course->course_version }}
                                        </small>

                                        <small class="fw-semibold">
                                            @if($course->course_amount > 0)
                                                ₱{{ number_format($course->course_amount, 2) }}
                                            @else
                                                Free
                                            @endif
                                        </small>

                                    </div>

                                    <h5 class="fw-bold mb-2">
                                        {{ $course->course_name }}
                                    </h5>

                                    <p class="text-muted small mb-3">

                                        {{ Str::limit($course->course_description, 110) }}

                                    </p>

                                    {{-- PAYMENT STATUS --}}
                                    <div class="mb-3">
                                    @if($schedule)
                                           
                                    @elseif(!$schedule)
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

                                            @elseif($payment->payment_status === 'submitted')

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
                                      
                                    @endif
                                    </div>
                                    

                                    {{-- COURSE COMPLETION / WEBINAR SCHEDULE --}}
                                    <div class="mb-3">

                                        @if($userCourse?->enrollment_status === 'completed')

                                            {{-- COURSE COMPLETED --}}
                                            <div class="p-3 rounded border border-success bg-light text-center">
                                                <!-- <span class="badge bg-success mb-2">
                                                    <i class="bi bi-check-circle-fill me-1"></i>
                                                    Completed
                                                </span> -->

                                                <div class="text-success fw-bold">
                                                    <i class="bi bi-mortarboard-fill me-1"></i>
                                                    Course Completed!
                                                </div>

                                                <small class="text-muted">
                                                    You have successfully completed this course.
                                                </small>
                                            </div>

                                        @else

                                            {{-- WEBINAR SCHEDULE --}}
                                            <small class="text-muted d-block mb-2">
                                                <i class="bi bi-camera-video me-1"></i>
                                                Webinar Schedule
                                            </small>

                                            @if($schedule)

                                                @php
                                                    $isScheduledToday = $schedule->webinar_date &&
                                                        \Carbon\Carbon::parse($schedule->webinar_date, 'Asia/Manila')->toDateString()
                                                        === now('Asia/Manila')->toDateString();
                                                @endphp

                                                <div class="p-3 rounded border border-success bg-light">

                                                    <div class="d-flex align-items-center mb-2">
                                                        <span class="badge bg-success">
                                                            <i class="bi bi-check-circle-fill me-1"></i>
                                                            Scheduled
                                                        </span>
                                                    </div>

                                                    <div class="small mb-3">

                                                        <div class="mb-2">
                                                            <i class="bi bi-calendar-event text-success me-2"></i>
                                                            <strong>Date:</strong>
                                                            {{ \Carbon\Carbon::parse($schedule->webinar_date)->format('F d, Y') }}
                                                        </div>

                                                        <div class="mb-2">
                                                            <i class="bi bi-clock text-success me-2"></i>
                                                            <strong>Time:</strong>
                                                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }}
                                                            -
                                                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}
                                                        </div>

                                                    </div>

                                                    @if($isScheduledToday)

                                                        {{-- JOIN WEBINAR --}}
                                                        @if($latestAttempt?->result !== 'Passed')

                                                            @if($schedule->webinar_link)

                                                                <a href="{{ $schedule->webinar_link }}"
                                                                    target="_blank"
                                                                    rel="noopener noreferrer"
                                                                    class="btn btn-primary btn-sm w-100 mb-2">

                                                                    <i class="bi bi-camera-video me-1"></i>
                                                                    Join Webinar

                                                                </a>

                                                            @endif

                                                        @endif

                                                        {{-- COURSE ASSESSMENT --}}
                                                        @if(!$course->has_assessment)

                                                            <div class="alert alert-info small text-center py-1 px-2 mb-1">
                                                                <i class="bi bi-info-circle me-1"></i>
                                                                No assessment is required for this course.
                                                            </div>

                                                        @elseif($schedule->assessment_enabled)

                                                            @if($latestAttempt && $latestAttempt->result === 'Passed')

                                                                <button class="btn btn-outline-success btn-sm w-100 mb-2" disabled>
                                                                    <i class="bi bi-check-circle-fill"></i>
                                                                    <strong>Assessment Passed!</strong>
                                                                </button>

                                                                <a href="{{ route('user.assessments.index', $userCourse->course_id) }}"
                                                                    class="btn btn-outline-success btn-sm w-100 mb-2">
                                                                    <i class="bi bi-clock-history me-1"></i>
                                                                    View Assessment
                                                                </a>

                                                            @elseif($latestAttempt && $latestAttempt->result === 'Failed')

                                                                <button class="btn btn-outline-danger btn-sm w-100 mb-2" disabled>
                                                                    <i class="bi bi-x-circle-fill"></i>
                                                                    <strong>Assessment Failed</strong>
                                                                </button>

                                                                <a href="{{ route('user.assessments.index', $course->course_id) }}"
                                                                    class="btn btn-outline-warning btn-sm w-100 mb-2">
                                                                    <i class="bi bi-arrow-repeat me-1"></i>
                                                                    Retake Assessment
                                                                </a>

                                                            @else

                                                                <a href="{{ route('user.assessments.index', $course->course_id) }}"
                                                                    class="btn btn-success btn-sm w-100">
                                                                    <i class="bi bi-clipboard-check me-1"></i>
                                                                    Take Course Assessment
                                                                </a>

                                                            @endif

                                                        @else

                                                            <button class="btn btn-outline-secondary btn-sm w-100" disabled>
                                                                <i class="bi bi-lock me-1"></i>
                                                                Assessment Not Yet Available
                                                            </button>

                                                        @endif

                                                    @else

                                                        @if(\Carbon\Carbon::parse($schedule->webinar_date)->isFuture())

                                                            <div class="alert alert-info small mb-0">
                                                                <i class="bi bi-info-circle me-1"></i>
                                                                Your webinar and course assessment will be available on your scheduled date.
                                                            </div>

                                                        @elseif($latestAttempt && $latestAttempt->result === 'Passed')

                                                            <button class="btn btn-outline-success btn-sm w-100 mb-2" disabled>
                                                                <i class="bi bi-check-circle-fill"></i>
                                                                <strong>Assessment Passed!</strong>
                                                            </button>

                                                            <a href="{{ route('user.assessments.index', $userCourse->course_id) }}"
                                                                class="btn btn-outline-success btn-sm w-100 mb-2">
                                                                <i class="bi bi-clock-history me-1"></i>
                                                                View Assessment
                                                            </a>

                                                        @else

                                                            <div class="alert alert-info small mb-0">
                                                                <i class="bi bi-info-circle me-1"></i>
                                                                Your scheduled webinar date has passed.
                                                            </div>

                                                        @endif

                                                    @endif

                                                </div>

                                            @else

                                                {{-- NOT YET SCHEDULED --}}
                                                <div class="p-3 rounded border bg-light">

                                                    <span class="badge bg-secondary mb-2">
                                                        <i class="bi bi-hourglass-split me-1"></i>
                                                        Not Yet Scheduled
                                                    </span>

                                                    <p class="text-muted small mb-0">
                                                        Your webinar schedule has not yet been assigned.
                                                        Please check again later.
                                                    </p>

                                                </div>

                                            @endif

                                        @endif


                                    </div>

                                    <div class="mt-auto">

                                        <div class="d-flex justify-content-between align-items-center mb-3">

                                            <!-- <small class="text-muted">
                                                <i class="bi bi-book me-1"></i>
                                                {{ $course->course_version }}
                                            </small>

                                            <small class="fw-semibold">
                                                @if($course->course_amount > 0)
                                                    ₱{{ number_format($course->course_amount, 2) }}
                                                @else
                                                    Free
                                                @endif
                                            </small> -->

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
