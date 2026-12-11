
@extends('layouts.app')

@section('title', $course->course_name)

@section('content')

<div class="container py-4">

    {{-- BACK BUTTON --}}
    <div class="mb-3">

        <a href="{{ route('user.courses.mandatory-course') }}"
           class="btn btn-outline-secondary btn-sm">

            <i class="bi bi-arrow-left me-1"></i>
            Back to Mandatory Courses

        </a>

    </div>

    {{-- COURSE BANNER --}}
    <div class="card border-0 shadow-sm overflow-hidden mb-4">

        @if($course->course_image)

            <div style="
                height: 300px;
                background-image: url('{{ asset('storage/' . $course->course_image) }}');
                background-size: cover;
                background-position: center;
            "></div>

        @else

            <div class="bg-light d-flex align-items-center justify-content-center"
                 style="height: 220px;">

                <i class="bi bi-book text-muted" style="font-size: 65px;"></i>

            </div>

        @endif

        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                <span class="badge bg-primary">
                    {{ $course->course_code }}
                </span>

                <span class="badge bg-success">
                    Mandatory Course
                </span>

            </div>

            <h2 class="fw-bold mb-2">
                {{ $course->course_name }}
            </h2>

            <p class="text-muted mb-3">
                {{ $course->course_description }}
            </p>

            <div class="d-flex flex-wrap gap-3">

                <span class="text-muted small">
                    <i class="bi bi-journal-text me-1"></i>
                    Version {{ $course->course_version }}
                </span>

                <span class="text-muted small">
                    <i class="bi bi-cash me-1"></i>

                    @if($course->course_amount > 0)
                        ₱{{ number_format($course->course_amount, 2) }}
                    @else
                        Free
                    @endif

                </span>

            </div>

        </div>

    </div>

    {{-- COURSE INTRODUCTION --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">

            <h5 class="fw-semibold mb-0">
                <i class="bi bi-info-circle me-2 text-primary"></i>
                About This Course
            </h5>

        </div>

        <div class="card-body p-4">

            <h4 class="fw-bold mb-3">
                Introduction
            </h4>

            @if($course->course_introduction)

                <div style="line-height: 1.9;">
                    <p>{{ $course->course_introduction }}</p>
                </div>

            @else

                <p class="text-muted mb-0">
                    No course introduction available.
                </p>

            @endif

        </div>

    </div>

    {{-- COURSE DETAILS --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">

            <h5 class="fw-semibold mb-0">
                <i class="bi bi-journal-bookmark me-2 text-primary"></i>
                Course Details
            </h5>

        </div>

        <div class="card-body p-4">

            <div class="row g-4">

                <div class="col-md-6">

                    <small class="text-muted d-block mb-1">
                        Course Code
                    </small>

                    <span class="fw-semibold">
                        {{ $course->course_code }}
                    </span>

                </div>


                <div class="col-md-6">

                    <small class="text-muted d-block mb-1">
                        Course Version
                    </small>

                    <span class="fw-semibold">
                        {{ $course->course_version }}
                    </span>

                </div>

                <div class="col-md-6">

                    <small class="text-muted d-block mb-1">
                        Course Type
                    </small>

                    <span class="fw-semibold">
                        Mandatory
                    </span>

                </div>

                <div class="col-md-6">

                    <small class="text-muted d-block mb-1">
                        Course Fee
                    </small>

                    <span class="fw-semibold">
                        @if($course->course_amount > 0)
                            ₱{{ number_format($course->course_amount, 2) }}
                        @else
                            Free
                        @endif
                    </span>

                </div>

            </div>

        </div>

    </div>

    {{-- COURSE PAYMENT --}}
    @if($course->course_amount > 0)

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-semibold mb-0">
                <i class="bi bi-credit-card me-2 text-primary"></i>
                Course Payment
            </h5>
        </div>

        <div class="card-body p-4">

            @php
                $payment = $userCourse?->latestPayment;
            @endphp

            <div class="mb-3">
                <small class="text-muted">Course Fee</small>
                <h3 class="fw-bold text-primary">
                    ₱{{ number_format($course->course_amount, 2) }}
                </h3>
            </div>

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ERROR MESSAGE --}}
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            {{-- VALIDATION ERRORS --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            {{-- PAYMENT STATUS --}}
            @if($payment)

                <div class="mb-3">

                    <small class="text-muted d-block mb-2">
                        Payment Status
                    </small>

                    @if($payment->payment_status === 'submitted')
                        <span class="badge bg-warning text-dark">
                            Payment Submitted
                        </span>

                    @elseif($payment->payment_status === 'resubmitted')
                        <span class="badge bg-info text-dark">
                            Payment Resubmitted
                        </span>

                    @elseif($payment->payment_status === 'verified')
                        <span class="badge bg-success">
                            Payment Verified
                        </span>

                    @elseif($payment->payment_status === 'returned')
                        <span class="badge bg-warning text-dark">
                            Returned for Correction
                        </span>

                    @elseif($payment->payment_status === 'rejected')
                        <span class="badge bg-danger">
                            Payment Rejected
                        </span>
                    @endif

                </div>

                @if($payment->latestReview)

                    <div class="alert alert-info">

                        <strong>Treasurer's Remarks:</strong>

                        <p class="mb-0 mt-1">
                            {{ $payment->latestReview->remarks ?? 'No remarks provided.' }}
                        </p>

                    </div>

                @endif

            @endif

            {{-- PREVIOUS PAYMENT SUBMISSION DETAILS --}}
            @if($payment)

                <div class="card border mb-4">

                    <div class="card-header bg-light py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-receipt me-2 text-primary"></i>
                            Payment Submission Details
                        </h6>
                    </div>

                    <div class="card-body p-3">

                        {{-- REFERENCE NUMBER --}}
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">
                                Reference Number
                            </small>

                            <div class="d-flex align-items-center gap-2">
                                <strong class="text-dark">
                                    {{ $payment->reference_number ?? 'Not available' }}
                                </strong>
                            </div>
                        </div>

                        <hr>

                        {{-- UPLOADED PROOF OF PAYMENT --}}
                        <div>
                            <small class="text-muted d-block mb-2">
                                Uploaded Proof of Payment
                            </small>

                            @if($payment->proof_of_payment)

                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">

                                    <div class="d-flex align-items-center gap-2">

                                        <i class="bi bi-file-earmark-check text-success fs-4"></i>

                                        <div>
                                            <strong class="d-block">
                                                {{ basename($payment->proof_of_payment) }}
                                            </strong>

                                            <small class="text-muted">
                                                Previously uploaded payment document
                                            </small>
                                        </div>

                                    </div>

                                    <a href="{{ route('user.courses.payment.proof', $payment->id) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn btn-outline-primary btn-sm">

                                            <i class="bi bi-eye me-1"></i>
                                            View File

                                    </a>

                                </div>

                            @else

                                <p class="text-muted mb-0">
                                    No proof of payment uploaded.
                                </p>

                            @endif

                        </div>

                    </div>

                </div>

            @endif

            {{-- UPLOAD FORM --}}
            @if(!$payment || $payment->payment_status === 'returned')

                <form action="{{ route('user.courses.payment.submit', $course->course_id) }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Reference Number <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                            name="reference_number"
                            class="form-control"
                            value="{{ old('reference_number', $payment?->reference_number) }}"
                            placeholder="Enter payment reference number"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Proof of Payment <span class="text-danger">*</span>
                        </label>

                        <input type="file"
                            name="proof_of_payment"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.pdf"
                            required>

                        <small class="text-muted">
                            Accepted formats: JPG, PNG, PDF. Maximum size: 5 MB.
                        </small>

                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload me-1"></i>
                        Submit Proof of Payment
                    </button>

                </form>

            @elseif(in_array($payment->payment_status, ['pending', 'resubmitted']))

            <div class="alert alert-info mb-0">

                <i class="bi bi-hourglass-split me-1"></i>

                @if($payment->payment_status === 'resubmitted')

                    Your corrected proof of payment has been resubmitted.
                    Please wait for Treasurer/Accounting validation.

                @else

                    Your proof of payment has been submitted.
                    Please wait for Treasurer/Accounting validation.

                @endif

            </div>

            @elseif($payment->payment_status === 'verified')

                <p class="text-success mb-0">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    Your payment has been successfully validated on <b>{{ $payment->updated_at->format('F d, Y') }} at {{ $payment->updated_at->format('h:i A') }}</b>.
                </p>

            @elseif($payment->payment_status === 'rejected')

                <div class="alert alert-danger mb-0">
                    <i class="bi bi-x-circle me-1"></i>
                    Your payment has been rejected. Please contact the Treasurer for assistance.
                </div>

            @endif

        </div>

    </div>

    @endif

    {{-- COURSE CONTENT --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">

            <h5 class="fw-semibold mb-0">
                <i class="bi bi-mortarboard me-2 text-primary"></i>
                Course Content
            </h5>

        </div>

        <div class="card-body p-4">

            @php
                $schedule = $userCourse?->latestSchedule;
                $paymentVerified = $userCourse?->latestPayment?->payment_status === 'verified';

                $isScheduledToday = $schedule?->webinar_date &&
                    \Carbon\Carbon::parse($schedule->webinar_date, 'Asia/Manila')->toDateString()
                    === now('Asia/Manila')->toDateString();
            @endphp


            @if(!$paymentVerified && $course->course_amount > 0)

                <div class="text-center py-4">

                    <i class="bi bi-lock text-muted"
                    style="font-size: 45px;"></i>

                    <h5 class="fw-bold mt-3">
                        Course Content Not Yet Available
                    </h5>

                    <p class="text-muted mb-0">
                        Your payment must be validated before the
                        Training Committee can assign your webinar schedule.
                    </p>

                </div>

            @elseif(!$schedule)

                <div class="text-center py-4">

                    <i class="bi bi-calendar-event text-primary"
                    style="font-size: 45px;"></i>

                    <h5 class="fw-bold mt-3">
                        Awaiting Webinar Schedule
                    </h5>

                    <p class="text-muted mb-0">
                        Your payment has been validated.
                        The Training Committee will provide your webinar
                        schedule and meeting link soon.
                    </p>

                </div>

            @else

                <div class="mb-4">

                    <span class="badge bg-success mb-3">
                        Webinar Scheduled
                    </span>

                    <h5 class="fw-bold">
                        Your Webinar Details
                    </h5>

                    <div class="row g-3 mt-2">

                        <div class="col-md-4">
                            <small class="text-muted d-block">
                                Webinar Date
                            </small>

                            <strong>
                                {{ $schedule->webinar_date->format('F d, Y') }}
                            </strong>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted d-block">
                                Start Time
                            </small>

                            <strong>
                                {{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }}
                            </strong>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted d-block">
                                End Time
                            </small>

                            <strong>
                                {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}
                            </strong>
                        </div>

                    </div>

                </div>

                <div class="d-flex flex-wrap gap-2">

                    <!-- @if($isScheduledToday)

                        @if($latestAttempt?->result !== 'Passed')
                            
                            @if(
                                $latestAttempt?->result !== 'Passed' &&
                                $userCourse->enrollment_status !== 'completed'
                            )

                                @if($schedule->webinar_link)

                                    <a href="{{ $schedule->webinar_link }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn btn-primary">

                                        <i class="bi bi-camera-video me-1"></i>
                                        Join Webinar

                                    </a>

                                @endif

                            @endif

                            {{-- COMPLETED COURSE BUTTON FOR COURSES WITHOUT ASSESSMENT --}}
                            @if(!$course->has_assessment)

                                @if($userCourse?->enrollment_status === 'completed')
                                    <div class="alert alert-success mt-3 w-100">

                                        <strong>
                                            <i class="bi bi-mortarboard-fill me-1"></i>
                                            Course Completed!
                                        </strong>

                                        <p class="mb-0 mt-1">
                                            Congratulations! You have successfully completed
                                            this course. You may review your assessment results
                                            through the buttons below.
                                        </p>

                                    </div>
                                @else

                                    <button type="button"
                                            class="btn btn-outline-success"
                                            data-bs-toggle="modal"
                                            data-bs-target="#completeCourseModal">

                                        <i class="bi bi-check-circle me-1"></i>
                                        Completed Course

                                    </button>

                                @endif

                            @endif

                        @endif

                        {{-- COURSE ASSESSMENT --}}
                        @if($course->has_assessment)
                            
                            @if($schedule->assessment_enabled)

                                @if(!$latestAttempt)

                                    {{-- NO ATTEMPT YET --}}
                                    <a href="{{ route('user.assessments.index', $course->course_id) }}"
                                        class="btn btn-success">

                                        <i class="bi bi-clipboard-check me-1"></i>
                                        Take Course Assessment

                                    </a>

                                @elseif($latestAttempt->result === 'Failed')

                                    {{-- FAILED --}}
                                    <div class="alert alert-danger mt-3 w-100">

                                        <strong>
                                            <i class="bi bi-x-circle-fill me-1"></i>
                                            Assessment Failed
                                        </strong>

                                        <p class="mb-0 mt-1">
                                            Unfortunately, you did not pass the assessment.
                                            You may retake the assessment.
                                        </p>

                                    </div>

                                    <div class="d-flex flex-wrap gap-2">

                                        <a href="{{ route('user.assessments.index', $course->course_id) }}"
                                            class="btn btn-danger btn-sm">

                                            <i class="bi bi-arrow-repeat me-1"></i>
                                            Retake Assessment

                                        </a>

                                    </div>

                                @elseif($latestAttempt->result === 'Passed')

                                    {{-- PASSED --}}
                                    <div class="alert alert-success mt-3 w-100">

                                        <strong>
                                            <i class="bi bi-check-circle-fill me-1"></i>
                                            Assessment Passed!
                                        </strong>

                                        <p class="mb-0 mt-1">
                                            Congratulations! You have successfully passed and completed
                                            the course assessment.
                                        </p>

                                    </div>

                                    <div class="d-flex flex-wrap gap-2">

                                        <a href="{{ route('user.assessments.history', $course->course_id) }}"
                                            class="btn btn-outline-primary">

                                            <i class="bi bi-clock-history me-1"></i>
                                            Assessment History

                                        </a>

                                        <a href="{{ route('user.assessments.result', [
                                                $course->course_id,
                                                $latestAttempt->attempt_id
                                            ]) }}"
                                            class="btn btn-success">

                                            <i class="bi bi-file-earmark-text me-1"></i>
                                            Assessment Details

                                        </a>

                                    </div>

                                @endif

                            @else

                                <button class="btn btn-outline-secondary" disabled>

                                    <i class="bi bi-lock me-1"></i>
                                    Assessment Not Yet Available

                                </button>

                            @endif

                        @else

                            {{-- NO ASSESSMENT REQUIRED --}}
                            <div class="alert alert-info mt-3 w-100 mb-0">

                                <i class="bi bi-info-circle me-1"></i>

                                No assessment is required for this course.

                            </div>

                        @endif

                    @else

                        <button class="btn btn-secondary" disabled>
                            <i class="bi bi-lock me-1"></i>
                            Webinar Not Yet Available
                        </button>

                    @endif -->

                {{-- COURSE COMPLETION / WEBINAR SCHEDULE --}}
                                    
                                        @if($userCourse?->enrollment_status === 'completed')

                                            {{-- COURSE COMPLETED --}}
                                            <div class="col-12 p-3 rounded border border-success bg-light text-center">
                                                <!-- <div class="badge bg-success mb-2">
                                                    <i class="bi bi-check-circle-fill me-1"></i>
                                                    Completed
                                                </div> -->
                                                
                                                <div class="text-success fw-bold">
                                                    <i class="bi bi-mortarboard-fill me-1"></i>
                                                    Course Completed!
                                                </div>

                                                <small class="text-muted">
                                                    You have successfully completed this course.
                                                </small>
                                            </div>

                                            @if(!$course->has_assessment)

                                                <div class="col-12 alert alert-info small text-center py-1 px-2 mb-1">
                                                    <i class="bi bi-info-circle me-1"></i>
                                                    No assessment is required for this course.
                                                </div>

                                            @endif

                                            @if($latestAttempt && $latestAttempt->result === 'Passed')

                                                <button class="btn btn-outline-success btn-sm w-100" disabled>
                                                    <i class="bi bi-check-circle-fill"></i>
                                                    <strong>You have successfully passed the assessment!</strong>
                                                </button>

                                                <a href="{{ route('user.assessments.index', $userCourse->course_id) }}"
                                                    class="btn btn-outline-success btn-sm w-100 mb-2">
                                                    <i class="bi bi-clock-history me-1"></i>
                                                    View Assessment
                                                </a>
                                            @endif

                                        @else

                                            @if($schedule)

                                                @php
                                                    $isScheduledToday = $schedule->webinar_date &&
                                                        \Carbon\Carbon::parse($schedule->webinar_date, 'Asia/Manila')->toDateString()
                                                        === now('Asia/Manila')->toDateString();
                                                @endphp

                                                <div class="col-12">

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

                                                            <button type="button"
                                                                    class="btn btn-outline-success btn-sm w-100 mb-2"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#completeCourseModal">

                                                                <i class="bi bi-check-circle me-1"></i>
                                                                Completed Course

                                                            </button>

                                                            <div class="col-12 alert alert-info small text-center py-1 px-2">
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

                {{-- COMPLETE COURSE CONFIRMATION MODAL --}}
                <div class="modal fade" id="completeCourseModal" tabindex="-1"
                    aria-labelledby="completeCourseModalLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered">

                        <div class="modal-content">

                            <div class="modal-header">

                                <h5 class="modal-title" id="completeCourseModalLabel">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Confirm Course Completion
                                </h5>

                                <button type="button" class="btn-close"
                                        data-bs-dismiss="modal"
                                        aria-label="Close"></button>

                            </div>

                            <div class="modal-body text-center py-4">

                                <i class="bi bi-patch-check text-success"
                                style="font-size: 3rem;"></i>

                                <h5 class="mt-3">Are you sure?</h5>

                                <p class="text-muted mb-0">
                                    Are you sure you want to mark
                                    <strong>{{ $course->course_title }}</strong>
                                    as completed?
                                </p>

                                <small class="text-muted">
                                    Once completed, this course will be marked as finished
                                    in your course enrollment.
                                </small>

                            </div>

                            <div class="modal-footer justify-content-center">

                                <button type="button"
                                        class="btn btn-outline-secondary"
                                        data-bs-dismiss="modal">
                                    Cancel
                                </button>

                                <form action="{{ route('user.courses.complete', $course->course_id) }}"
                                    method="POST">

                                    @csrf

                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Yes, Complete Course
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection