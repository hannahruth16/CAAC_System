
@extends('layouts.app')

@section('title', 'View Course')

@section('content')

<div class="container py-4">

    {{-- Header --}}
    <div class="mb-4">
        <h2 class="heading fw-bold">View Course</h2>
        <p class="text-muted mb-0">
            View the details and information of this course.
        </p>
    </div>


    {{-- COURSE BACKGROUND IMAGE --}}
    <div class="card border-0 shadow-sm mb-4 overflow-hidden">

        @if($course->course_image)
            <div style="
                height: 300px;
                background-image: url('{{ asset('storage/' . $course->course_image) }}');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            ">
            </div>
        @else
            <div class="bg-light d-flex align-items-center justify-content-center"
                 style="height: 220px;">

                <div class="text-center text-muted">
                    <i class="bi bi-image fs-1"></i>
                    <p class="mb-0 mt-2">No course background image uploaded.</p>
                </div>

            </div>
        @endif

        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                <div>
                    <span class="badge bg-primary mb-2">
                        {{ $course->course_code }}
                    </span>

                    <h3 class="fw-bold mb-1">
                        {{ $course->course_name }}
                    </h3>

                    <p class="text-muted mb-0">
                        {{ $course->course_description }}
                    </p>
                </div>

                <div class="d-flex gap-2 flex-wrap">

                    @if($course->course_status == 'Publish')
                        <span class="badge bg-success px-3 py-2">
                            Published
                        </span>
                    @else
                        <span class="badge bg-secondary px-3 py-2">
                            Draft
                        </span>
                    @endif

                    @if($course->is_mandatory)
                        <span class="badge bg-warning text-dark px-3 py-2">
                            Mandatory
                        </span>
                    @else
                        <span class="badge bg-info text-dark px-3 py-2">
                            Optional
                        </span>
                    @endif

                </div>

            </div>

        </div>
    </div>


    {{-- COURSE INFORMATION --}}
    <div class="card border-0 shadow-sm mb-4">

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
                <div class="col-12">

                    <label class="form-label fw-semibold text-muted">
                        Course Description
                    </label>

                    <div class="form-control bg-light"
                        style="min-height: 100px;">
                        <p>{{ $course->course_description }}</p>
                    </div>

                </div>


                {{-- Course Amount --}}
                <div class="col-md-6">

                    <label class="form-label fw-semibold text-muted">
                        Course Amount
                    </label>

                    <div class="form-control bg-light">
                        ₱{{ number_format($course->course_amount, 2) }}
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


                {{-- Course Status --}}
                <div class="col-md-6">

                    <label class="form-label fw-semibold text-muted">
                        Course Status
                    </label>

                    <div class="form-control bg-light">
                        {{ $course->course_status }}
                    </div>

                </div>


                {{-- Mandatory Status --}}
                <div class="col-md-6">

                    <label class="form-label fw-semibold text-muted">
                        Mandatory Status
                    </label>

                    <div class="form-control bg-light">
                        {{ $course->is_mandatory ? 'Yes' : 'No' }}
                    </div>

                </div>

                {{-- Assessment Status --}}
                <div class="col-md-6">

                    <label class="form-label fw-semibold text-muted">
                        Assessment Requirement
                    </label>

                    <div class="form-control bg-light">

                        @if($course->has_assessment)

                            <span class="text-success fw-semibold">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                Enabled
                            </span>

                        @else

                            <span class="text-secondary fw-semibold">
                                <i class="bi bi-x-circle-fill me-1"></i>
                                Not Required
                            </span>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- COURSE INTRODUCTION --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white border-bottom py-3">

            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-file-text me-2 text-primary"></i>
                Course Introduction
            </h5>

        </div>

        <div class="card-body p-4">

            @if($course->course_introduction)

                <div style="line-height: 1.8;">
                    <p>{{ $course->course_introduction }}</p>
                </div>

            @else

                <div class="text-center text-muted py-4">
                    <i class="bi bi-file-earmark-text fs-1"></i>
                    <p class="mb-0 mt-2">
                        No course introduction has been added yet.
                    </p>
                </div>

            @endif

        </div>

    </div>


    {{-- BUTTONS --}}
    <div class="d-flex justify-content-end gap-2 mt-4">

        <a href="{{ route('admin.courses.course-management') }}"
           class="btn btn-outline-secondary px-4">

            <i class="bi bi-arrow-left me-1"></i>
            Back

        </a>

        <a href="{{ route('admin.courses.editCourse', $course->course_id) }}"
           class="btn btn-primary px-4">

            <i class="bi bi-pencil-square me-1"></i>
            Edit Course

        </a>

    </div>

</div>

@endsection