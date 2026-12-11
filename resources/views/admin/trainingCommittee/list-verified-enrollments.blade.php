
@extends('layouts.app')

@section('title', 'List of Verified Enrollments')

@section('content')

<div class="container py-5">

    {{-- HEADER --}}
    <div class="mb-4">
        <h2 class="heading" style="color: #00441b;">
            List of Verified Enrollments
        </h2>

        <p class="text-muted">
            Manage verified member enrollments and webinar schedules.
        </p>
    </div>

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

    {{-- MAIN CARD --}}
    <div class="card border-0 shadow-sm">

        {{-- STATUS TABS --}}
        <div class="card-header bg-white pt-3">

            <ul class="nav nav-tabs card-header-tabs">

                @foreach($statuses as $tab)

                    <li class="nav-item">

                        <a href="{{ route('trainingCommittee.list-verified-enrollments', [
                            'status' => $tab,
                            'search' => $search
                        ]) }}"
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
                  action="{{ route('trainingCommittee.list-verified-enrollments') }}"
                  class="row g-2 mb-4">

                <input type="hidden"
                       name="status"
                       value="{{ $status }}">

                <div class="col-md-8">

                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           class="form-control"
                           placeholder="Search member name, email, or course...">

                </div>

                <div class="col-md-2">

                    <button type="submit"
                            class="btn btn-success w-100">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>

                </div>

                <div class="col-md-2">

                    <a href="{{ route('trainingCommittee.list-verified-enrollments', [
                        'status' => $status
                    ]) }}"
                       class="btn btn-outline-secondary w-100">
                        Reset
                    </a>

                </div>

            </form>

            {{-- VERIFIED ENROLLMENTS TABLE --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>No.</th>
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

                                    @if(strtolower($userCourse->enrollment_status ?? '') === 'completed')

                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle-fill me-1"></i>
                                            Completed
                                        </span>

                                    @elseif($schedule)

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
                                <td colspan="7"
                                    class="text-center text-muted py-5">

                                    <i class="bi bi-calendar-x display-4"></i>

                                    <h6 class="fw-bold mt-3">
                                        No Verified Enrollments Found
                                    </h6>

                                    <p class="mb-0">
                                        There are currently no verified course enrollments matching your search.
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

                    @if($userCourses->total() > 0)

                        Showing {{ $userCourses->firstItem() }} to
                        {{ $userCourses->lastItem() }} of
                        {{ $userCourses->total() }} enrollments

                    @else

                        Showing 0 enrollments

                    @endif

                </small>

                {{ $userCourses->appends(request()->query())->links() }}

            </div>

        </div>

    </div>

</div>

@endsection