
@extends('layouts.app')

@section('title', 'Training Committee Dashboard')

@section('content')

<div class="container-fluid py-4">

    <br>

    {{-- PAGE HEADER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h3 class="fw-bold mb-1" style="color: #00441b;">
                        <i class="bi bi-calendar2-week me-2"></i>
                        Training Committee Dashboard
                    </h3>
                    <p class="text-muted mb-0">
                        Manage mandatory course webinar schedules and assessment availability.
                    </p>
                </div>

                <span class="badge rounded-pill px-3 py-2"
                      style="background: #e8f5e9; color: #1b5e20;">
                    <i class="bi bi-shield-check me-1"></i>
                    Training Committee
                </span>
            </div>
        </div>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        {{-- FOR SCHEDULING --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">For Scheduling</p>
                            <h2 class="fw-bold mb-1 text-warning">
                                {{ $totalForScheduling }}
                            </h2>
                            <small class="text-muted">Awaiting webinar schedule</small>
                        </div>

                        <div class="rounded-circle p-2" style="background: #fff3cd;">
                            <i class="bi bi-calendar-plus fs-3 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SCHEDULED --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Scheduled</p>
                            <h2 class="fw-bold mb-1 text-primary">
                                {{ $totalScheduled }}
                            </h2>
                            <small class="text-muted">Webinar schedule assigned</small>
                        </div>

                        <div class="rounded-circle p-2" style="background: #cfe2ff;">
                            <i class="bi bi-calendar-check fs-3 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ASSESSMENT ENABLED --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Assessment Enabled</p>
                            <h2 class="fw-bold mb-1 text-success">
                                {{ $totalAssessmentEnabled }}
                            </h2>
                            <small class="text-muted">Ready to take assessment</small>
                        </div>

                        <div class="rounded-circle p-2" style="background: #d1e7dd;">
                            <i class="bi bi-file-earmark-check fs-3 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TOTAL VERIFIED --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Total Verified Enrollments</p>
                            <h2 class="fw-bold mb-1" style="color: #00441b;">
                                {{ $totalVerified }}
                            </h2>
                            <small class="text-muted">Eligible for scheduling</small>
                        </div>

                        <div class="rounded-circle p-2" style="background: #e8f5e9;">
                            <i class="bi bi-people fs-3" style="color: #00441b;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- VERIFIED ENROLLMENTS TABLE --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-0 p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #00441b;">
                        <i class="bi bi-calendar2-week me-2"></i>
                        Verified Course Enrollments
                    </h5>

                    <p class="text-muted small mb-0">
                        Assign and manage webinar schedules for members with verified payments.
                    </p>
                </div>

                <span class="badge bg-success px-3 py-2">
                    {{ $userCourses->total() }} Verified Enrollments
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
                            <th>Payment Status</th>
                            <th>Webinar Schedule</th>
                            <th>Assessment</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($userCourses as $userCourse)

                            @php
                                $member = $userCourse->user;
                                $registration = $member?->registration;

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

                                $course = $userCourse->course;

                                $courseName = $course?->course_name
                                    ?? $course?->name
                                    ?? $course?->title
                                    ?? 'Mandatory Course';

                                $payment = $userCourse->latestPayment;
                                $schedule = $userCourse->latestSchedule;
                            @endphp

                            <tr>

                                {{-- NUMBER --}}
                                <td>
                                    {{ $userCourses->firstItem() + $loop->index }}
                                </td>

                                {{-- MEMBER INFORMATION --}}
                                <td>
                                    <div class="fw-semibold">
                                        {{ $memberName }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $member?->email ?? 'No email available' }}
                                    </small>
                                </td>

                                {{-- COURSE --}}
                                <td>
                                    {{ $courseName }}
                                </td>

                                {{-- PAYMENT STATUS --}}
                                <td>
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Verified
                                    </span>
                                </td>

                                {{-- WEBINAR SCHEDULE --}}
                                <td>
                                    @if($schedule)
                                        <div class="fw-semibold">
                                            {{ $schedule->webinar_date?->format('M d, Y') ?? 'N/A' }}
                                        </div>

                                        <small class="text-muted">
                                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }}
                                            -
                                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}
                                        </small>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            Not Yet Scheduled
                                        </span>
                                    @endif
                                </td>

                                {{-- ASSESSMENT --}}
                                <td>
                                    @if($schedule?->assessment_enabled)
                                        <span class="badge bg-success">
                                            <i class="bi bi-unlock me-1"></i>
                                            Enabled
                                        </span>
                                    @elseif($schedule)
                                        <span class="badge bg-secondary">
                                            <i class="bi bi-lock me-1"></i>
                                            Disabled
                                        </span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>

                                {{-- ACTION --}}
                                <td class="text-center">
                                    @if($schedule)
                                        <a href="{{ route('trainingCommittee.edit', $userCourse->id) }}"
                                           class="btn btn-sm btn-outline-success px-3">
                                            <i class="bi bi-pencil-square me-1"></i>
                                            Edit Schedule
                                        </a>
                                    @else
                                        <a href="{{ route('trainingCommittee.assign', $userCourse->id) }}"
                                           class="btn btn-sm btn-success px-3">
                                            <i class="bi bi-calendar-plus me-1"></i>
                                            Assign Schedule
                                        </a>
                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <i class="bi bi-calendar-x display-4 text-muted"></i>

                                    <h6 class="fw-bold mt-3">
                                        No Verified Enrollments
                                    </h6>

                                    <p class="text-muted mb-0">
                                        There are currently no course enrollments with verified payments.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            @if($userCourses->hasPages())
                <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">

                    <small class="text-muted">
                        Showing {{ $userCourses->firstItem() }} to
                        {{ $userCourses->lastItem() }} of
                        {{ $userCourses->total() }} enrollments
                    </small>

                    {{ $userCourses->links() }}

                </div>
            @endif

        </div>
    </div>

</div>

@endsection