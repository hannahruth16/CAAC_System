@extends('layouts.app')

@section('title', 'Assessment History')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-3">

        <a href="{{ route('user.assessments.index', $userCourse->course_id) }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
                Back to Assessment
        </a>

    </div>

    {{-- PAGE HEADER --}}
    <div class="card border-0 shadow-sm heading-card mb-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <h3 class="fw-bold mb-2" style="color: #00441b;">
                        <i class="bi bi-clock-history me-2"></i>
                        Assessment History
                    </h3>

                    <p class="text-muted mb-0">
                        Review your previous assessment attempts and results.
                    </p>
                </div>

            </div>

        </div>
    </div>


    {{-- COURSE INFORMATION --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-1">
                {{ $userCourse->course->course_name ?? 'Course' }}
            </h5>

            <small class="text-muted">
                Assessment records for this course
            </small>

        </div>
    </div>


    {{-- SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <small class="text-muted">Total Attempts</small>
                    <h2 class="fw-bold mb-0">
                        {{ $totalAttempts }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <small class="text-muted">Passed</small>
                    <h2 class="fw-bold text-success mb-0">
                        {{ $passedAttempts }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <small class="text-muted">Failed</small>
                    <h2 class="fw-bold text-danger mb-0">
                        {{ $failedAttempts }}
                    </h2>
                </div>
            </div>
        </div>

    </div>


    {{-- ASSESSMENT HISTORY TABLE --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-list-ul me-2"></i>
                Previous Attempts
            </h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Assessment</th>
                            <th>Attempt</th>
                            <th>Date Submitted</th>
                            <th>Score</th>
                            <th>Points</th>
                            <th>Result</th>
                            <!-- <th class="text-center">Action</th> -->
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($attempts as $attempt)

                            <tr>

                                <td class="px-4">
                                    <div class="fw-semibold">
                                        {{ $attempt->assessment->assessment_title ?? 'Assessment' }}
                                    </div>

                                    <small class="text-muted">
                                        Passing Score:
                                        {{ number_format($attempt->assessment->passing_score, 2) }}%
                                    </small>
                                </td>

                                <td>
                                    Attempt {{ $attempt->attempt_number }}
                                </td>

                                <td>
                                    {{ $attempt->submitted_at?->format('M d, Y h:i A') }}
                                </td>

                                <td>
                                    <strong>
                                        {{ number_format($attempt->score_percentage, 2) }}%
                                    </strong>
                                </td>

                                <td>
                                    {{ number_format($attempt->earned_points, 2) }}
                                    /
                                    {{ number_format($attempt->total_points, 2) }}
                                </td>

                                <td>
                                    @if($attempt->result === 'Passed')
                                        <span class="badge bg-success">
                                            Passed
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Failed
                                        </span>
                                    @endif
                                </td>

                                <!-- <td class="text-center">

                                    <a href="{{ route('user.assessments.result', $attempt->attempt_id) }}"
                                       class="btn btn-sm btn-outline-success">

                                        <i class="bi bi-eye me-1"></i>
                                        View Result

                                    </a>

                                </td> -->

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <i class="bi bi-clock-history display-5 text-muted"></i>

                                    <h6 class="fw-bold mt-3">
                                        No Assessment History
                                    </h6>

                                    <p class="text-muted mb-0">
                                        You have not submitted any assessments for this course yet.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection