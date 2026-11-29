
@extends('layouts.app')

@section('title', 'View Course')

@section('content')

<div class="container py-4">

    {{-- Header --}}
    <div class="mb-3">
        <h2 class="heading fw-bold">View Course</h2>
        <p class="text-muted mb-0">
            View the details and information of this course.
        </p>
    </div>

    {{-- Course Information Card --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-journal-text me-2 text-primary"></i>
                Course Information
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="row g-4">

                {{-- Course Code --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-muted">
                        Course Code
                    </label>
                    <div class="form-control bg-light">
                        {{ $course->course_code }}
                    </div>
                </div>

                {{-- Course Name --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-muted">
                        Course Name
                    </label>
                    <div class="form-control bg-light">
                        {{ $course->course_name }}
                    </div>
                </div>

                {{-- Course Description --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-muted">
                        Course Description
                    </label>
                    <div class="form-control bg-light" style="min-height: 100px;">
                        {{ $course->course_description }}
                    </div>
                </div>

                {{-- Course Status --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-muted">
                        Course Status
                    </label>
                    <div class="form-control bg-light">
                        {{ $course->course_status }}
                    </div>

                    <label class="form-label fw-semibold text-muted mt-3">
                        Is Mandatory
                    </label>
                    <div class="form-control bg-light">
                        {{ $course->is_mandatory ? 'True' : 'False' }}
                    </div>
                </div>

                {{-- Course Amount --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-muted">
                        Course Amount
                    </label>
                    <div class="form-control bg-light">
                        {{ number_format($course->course_amount, 2) }}
                    </div>
                </div>

                {{-- Course Version --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-muted">
                        Course Version
                    </label>
                    <div class="form-control bg-light">
                        {{ $course->course_version }}
                    </div>
                </div>

            </div>

            {{-- Buttons --}}
            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">

                <a href="{{ route('admin.courses.course-management') }}"
                   class="btn btn-outline-secondary px-4">
                    <i class="bi bi-arrow-left me-1"></i>
                    Back
                </a>

            </div>

        </div>
    </div>

</div>

@endsection
