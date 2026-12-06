@extends('layouts.app')

@section('title', 'View Assessment')

@section('content')

<div class="container py-5">

    {{-- Header --}}
    <div class="mb-4 d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h2 class="heading">
            Assessment Details
            </h2>

            <p class="text-muted">
                View the details and information of this course assessment.
            </p>
        </div>

        {{-- Manage Questions --}}
        <a href="{{ route('admin.assessments.questions', $assessment->assessment_id) }}"
            class="btn btn-success">
            <i class="bi bi-list-check"></i>
            Manage Questions
        </a>

    </div>

    {{-- Main Card --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            {{-- Assessment Information --}}
            <div class="d-flex justify-content-between align-items-center mb-4">

                <h5 class="fw-bold mb-0">
                    Assessment Information
                </h5>

                @if($assessment->status == 'Published')

                    <span class="badge bg-success">
                        Published
                    </span>

                @else

                    <span class="badge bg-secondary">
                        Draft
                    </span>

                @endif

            </div>

            <div class="row g-4">

                {{-- Assessment Code --}}
                <div class="col-md-6">

                    <label class="text-muted small fw-semibold">
                        Assessment Code
                    </label>

                    <p class="fw-semibold mb-0">
                        {{ $assessment->assessment_code }}
                    </p>

                </div>


                {{-- Assessment Title --}}
                <div class="col-md-6">

                    <label class="text-muted small fw-semibold">
                        Assessment Title
                    </label>

                    <p class="fw-semibold mb-0">
                        {{ $assessment->assessment_title }}
                    </p>

                </div>


                {{-- Course --}}
                <div class="col-md-6">

                    <label class="text-muted small fw-semibold">
                        Associated Course
                    </label>

                    <p class="fw-semibold mb-0">
                        {{ $assessment->course->course_name ?? 'N/A' }}
                    </p>

                    @if($assessment->course)
                        <small class="text-muted">
                            {{ $assessment->course->course_code }}
                        </small>
                    @endif

                </div>


                {{-- Assessment Type --}}
                <div class="col-md-6">

                    <label class="text-muted small fw-semibold">
                        Assessment Type
                    </label>

                    <p class="fw-semibold mb-0">
                        {{ ucwords(str_replace('_', ' ', $assessment->assessment_type)) }}
                    </p>

                </div>


                {{-- Passing Score --}}
                <div class="col-md-6">

                    <label class="text-muted small fw-semibold">
                        Passing Score
                    </label>

                    <p class="fw-semibold mb-0">
                        {{ number_format((float) $assessment->passing_score, 2) }}%
                    </p>

                </div>


                {{-- Status --}}
                <div class="col-md-6">

                    <label class="text-muted small fw-semibold">
                        Assessment Status
                    </label>

                    <p class="mb-0">

                        @if($assessment->status == 'Published')

                            <span class="badge bg-success">
                                Published
                            </span>

                        @else

                            <span class="badge bg-secondary">
                                Draft
                            </span>

                        @endif

                    </p>

                </div>


                {{-- Description --}}
                <div class="col-md-12">

                    <label class="text-muted small fw-semibold">
                        Assessment Description
                    </label>

                    <div class="border rounded p-3 bg-light">

                        {{ $assessment->description ?: 'No description provided.' }}

                    </div>

                </div>

            </div>


            <hr class="my-4">


            {{-- Record Information --}}
            <h5 class="fw-bold mb-4">
                Record Information
            </h5>

            <div class="row g-4">

                {{-- Created By --}}
                <div class="col-md-6">

                    <label class="text-muted small fw-semibold">
                        Created By
                    </label>

                    <p class="mb-0">
                        {{ $assessment->creator->username ?? 'N/A' }}
                    </p>

                </div>


                {{-- Updated By --}}
                <div class="col-md-6">

                    <label class="text-muted small fw-semibold">
                        Last Updated By
                    </label>

                    <p class="mb-0">
                        {{ $assessment->updater->username ?? 'N/A' }}
                    </p>

                </div>


                {{-- Date Created --}}
                <div class="col-md-6">

                    <label class="text-muted small fw-semibold">
                        Date Created
                    </label>

                    <p class="mb-0">
                        {{ $assessment->created_at?->format('F d, Y h:i A') ?? 'N/A' }}
                    </p>

                </div>


                {{-- Last Updated --}}
                <div class="col-md-6">

                    <label class="text-muted small fw-semibold">
                        Last Updated
                    </label>

                    <p class="mb-0">
                        {{ $assessment->updated_at?->format('F d, Y h:i A') ?? 'N/A' }}
                    </p>

                </div>

            </div>


            {{-- Buttons --}}
            <div class="d-flex justify-content-end gap-2 mt-4">

                <a href="{{ route('admin.assessments.assessment') }}"
                   class="btn btn-outline-secondary">

                    <i class="bi bi-arrow-left me-1"></i>
                    Back

                </a>

            </div>

        </div>

    </div>

</div>

@endsection
