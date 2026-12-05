
@extends('layouts.app')

@section('title', 'Edit Webinar Schedule')

@section('content')

<div class="container-fluid py-4">

    <br>

    {{-- PAGE HEADER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <h3 class="fw-bold mb-1" style="color: #00441b;">
                        <i class="bi bi-calendar-event me-2"></i>
                        Edit Webinar Schedule
                    </h3>

                    <p class="text-muted mb-0">
                        Update the assigned webinar schedule and meeting link.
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

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Please check the following:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- MEMBER AND COURSE INFORMATION --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white border-0 p-4">
            <h5 class="fw-bold mb-0" style="color: #00441b;">
                <i class="bi bi-person-vcard me-2"></i>
                Enrollment Information
            </h5>
        </div>

        <div class="card-body px-4 pb-4">

            @php
                $userCourse = $schedule->userCourse;
                $member = $userCourse?->user;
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

                $courseName = $userCourse?->course?->course_name
                    ?? $userCourse?->course?->name
                    ?? $userCourse?->course?->title
                    ?? 'Mandatory Course';

                $payment = $userCourse?->latestPayment;
            @endphp

            <div class="row g-4">

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Member Name</small>
                    <div class="fw-semibold">{{ $memberName }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Email Address</small>
                    <div class="fw-semibold">
                        {{ $member?->email ?? 'N/A' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Mandatory Course</small>
                    <div class="fw-semibold">{{ $courseName }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Payment Status</small>

                    @if($payment?->payment_status === 'verified')
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle me-1"></i>
                            Verified
                        </span>
                    @else
                        <span class="badge bg-warning text-dark">
                            Not Verified
                        </span>
                    @endif
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Payment Amount</small>
                    <div class="fw-semibold">
                        ₱{{ number_format((float) ($payment?->amount ?? 0), 2) }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Reference Number</small>
                    <div class="fw-semibold">
                        {{ $payment?->reference_number ?? 'N/A' }}
                    </div>
                </div>

            </div>

        </div>
    </div>

    {{-- EDIT WEBINAR SCHEDULE FORM --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-0 p-4">
            <h5 class="fw-bold mb-1" style="color: #00441b;">
                <i class="bi bi-camera-video me-2"></i>
                Webinar Schedule Details
            </h5>

            <p class="text-muted small mb-0">
                Modify the existing webinar schedule information.
            </p>
        </div>

        <div class="card-body px-4 pb-4">

            <form action="{{ route('trainingCommittee.update', $schedule->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row g-4">

                    {{-- WEBINAR DATE --}}
                    <div class="col-md-12">
                        <label for="webinar_date" class="form-label fw-semibold">
                            Webinar Date <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="webinar_date"
                               id="webinar_date"
                               class="form-control @error('webinar_date') is-invalid @enderror"
                               value="{{ old('webinar_date', \Carbon\Carbon::parse($schedule->webinar_date)->format('Y-m-d')) }}"
                               min="{{ now()->toDateString() }}"
                               required>

                        @error('webinar_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- START TIME --}}
                    <div class="col-md-6">
                        <label for="start_time" class="form-label fw-semibold">
                            Start Time <span class="text-danger">*</span>
                        </label>

                        <input type="time"
                               name="start_time"
                               id="start_time"
                               class="form-control @error('start_time') is-invalid @enderror"
                               value="{{ old('start_time', \Carbon\Carbon::parse($schedule->start_time)->format('H:i')) }}"
                               required>

                        @error('start_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- END TIME --}}
                    <div class="col-md-6">
                        <label for="end_time" class="form-label fw-semibold">
                            End Time <span class="text-danger">*</span>
                        </label>

                        <input type="time"
                               name="end_time"
                               id="end_time"
                               class="form-control @error('end_time') is-invalid @enderror"
                               value="{{ old('end_time', \Carbon\Carbon::parse($schedule->end_time)->format('H:i')) }}"
                               required>

                        @error('end_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- WEBINAR LINK --}}
                    <div class="col-md-12">
                        <label for="webinar_link" class="form-label fw-semibold">
                            Webinar Meeting Link <span class="text-danger">*</span>
                        </label>

                        <input type="url"
                               name="webinar_link"
                               id="webinar_link"
                               class="form-control @error('webinar_link') is-invalid @enderror"
                               value="{{ old('webinar_link', $schedule->webinar_link) }}"
                               placeholder="https://meet.google.com/... or https://zoom.us/..."
                               required>

                        @error('webinar_link')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Enter the complete meeting URL that the member will use to join the webinar.
                        </small>
                    </div>

                </div>

                <hr class="my-4">

                {{-- ACTION BUTTONS --}}
                <div class="d-flex justify-content-end gap-2 flex-wrap">

                    <a href="{{ route('trainingCommittee.dashboard') }}"
                       class="btn btn-outline-secondary px-4">
                        <i class="bi bi-arrow-left me-1"></i>
                        Back
                    </a>

                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-save me-1"></i>
                        Update Schedule
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection