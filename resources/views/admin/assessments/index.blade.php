@extends('layouts.app')

@section('title', 'Course Assessment')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-3">

        <a href="{{ route('user.courses.mandatory-course') }}"
           class="btn btn-outline-secondary btn-sm">

            <i class="bi bi-arrow-left me-1"></i>
            Back to Mandatory Courses

        </a>

    </div>

    {{-- PAGE HEADER --}}
    <div class="card border-0 shadow-sm heading-card mb-4">

        <div class="card-body p-4">

            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">

                <div>
                    <h3 class="fw-bold mb-2" style="color: #00441b;">
                        <i class="bi bi-clipboard-check me-2"></i>
                        Course Assessment
                    </h3>

                    <p class="text-muted mb-0">
                        View and take the available assessment for your course.
                    </p>
                </div>

            </div>

        </div>
    </div>

    {{-- COURSE INFORMATION --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4">

            <div class="d-flex align-items-center gap-3">

                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width: 55px; height: 55px; background: #e8f5e9;">

                    <i class="bi bi-book-half fs-3"
                       style="color: #00441b;"></i>

                </div>

                <div>
                    <h5 class="fw-bold mb-1">
                        {{ $userCourse->course->course_name ?? 'Course' }}
                    </h5>

                    <small class="text-muted">
                        Available Course Assessments
                    </small>
                </div>

            </div>

        </div>

    </div>

    {{-- ASSESSMENT LIST --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-list-check me-2"></i>
                Available Assessments
            </h5>
        </div>

        <div class="card-body p-4">

            @forelse($assessments as $assessment)

                @php
                    $latestAttempt = $assessment->latestAttempt;
                @endphp

                <div class="border rounded-3 p-4 mb-3">

                    <div class="d-flex justify-content-between align-items-start flex-wrap">

                        <div class="flex-grow-1">

                            <div class="d-flex justify-content-between align-items-start flex-wrap">
                                <h5 class="fw-bold mb-2">
                                    {{ $assessment->assessment_title }}
                                </h5>
                         
                                <span class="badge bg-success mb-3">
                                    Published
                                </span>
                            </div>

                            <p class="text-muted mb-3">
                                {{ $assessment->description ?: 'No assessment description provided.' }}
                            </p>

                            <div class="d-flex flex-wrap gap-3">

                                <span class="text-muted small">
                                    <i class="bi bi-question-circle me-1"></i>
                                    {{ $assessment->questions->count() }} Questions
                                </span>

                                <span class="text-muted small">
                                    <i class="bi bi-award me-1"></i>
                                    Passing Score:
                                    {{ number_format($assessment->passing_score, 2) }}%
                                </span>

                                <span class="text-muted small">
                                    <i class="bi bi-arrow-repeat me-1"></i>
                                    Multiple Attempts Allowed
                                </span>

                            </div>

                            {{-- LATEST ASSESSMENT RESULT --}}
                            @if($latestAttempt && $latestAttempt->result === 'Passed')

                                <div class="alert alert-success mt-3 mb-0 py-2">
                                    <i class="bi bi-check-circle-fill me-1"></i>
                                    <strong>Assessment Passed!</strong>

                                    <div class="small">
                                        Score:
                                        {{ number_format($latestAttempt->score_percentage, 2) }}%
                                    </div>
                                </div>

                            @elseif($latestAttempt && $latestAttempt->result === 'Failed')

                                <div class="alert alert-danger mt-3 mb-0 py-2">
                                    <i class="bi bi-x-circle-fill me-1"></i>
                                    <strong>Assessment Failed</strong>

                                    <div class="small">
                                        Score: {{ number_format($latestAttempt->score_percentage, 2) }}%
                                    </div>
                                </div>

                            @elseif($latestAttempt)

                                <div class="alert alert-info mt-3 mb-0 py-2">
                                    <i class="bi bi-info-circle-fill me-1"></i>
                                    <strong>Assessment Result Pending</strong>
                                </div>

                            @endif

                        </div>
        
                    </div>
                    <br>
                    <div class="d-flex justify-content-between align-items-start flex-wrap">
                        {{-- ASSESSMENT ACTION --}}
                        <div>
                            @if($latestAttempt && $latestAttempt->result === 'Passed')

                                <a href="{{ route('user.assessments.history', $userCourse->course_id) }}"
                                    class="btn btn-outline-success">
                                    <i class="bi bi-clock-history me-1"></i>
                                    Assessment History
                                </a>

                                <a href="{{ route('user.assessments.result', $latestAttempt->attempt_id) }}"
                                    class="btn btn-success">
                                    <i class="bi bi-eye me-1"></i>
                                    Assessment Details
                                </a>

                            @elseif($latestAttempt && $latestAttempt->result === 'Failed')

                                <form method="POST"
                                    action="{{ route('user.assessments.start', $assessment->assessment_id) }}">

                                    @csrf

                                    <button type="submit" class="btn btn-warning">
                                        <i class="bi bi-arrow-repeat me-1"></i>
                                        Retake Assessment
                                    </button>

                                </form>

                            @elseif($latestAttempt)

                                <button class="btn btn-outline-secondary" disabled>
                                    <i class="bi bi-clock me-1"></i>
                                    Awaiting Result
                                </button>

                            @else

                                <form method="POST"
                                    action="{{ route('user.assessments.start', $assessment->assessment_id) }}">

                                    @csrf

                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-play-circle me-1"></i>
                                        Start Assessment
                                    </button>

                                </form>

                            @endif
                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center py-5">

                    <i class="bi bi-clipboard-x display-4 text-muted"></i>

                    <h5 class="fw-bold mt-3">
                        No Available Assessment
                    </h5>

                    <p class="text-muted mb-0">
                        There are currently no published assessments for this course.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection