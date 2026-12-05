@extends('layouts.app')

@section('title', 'Add Assessment')

@section('content')

<div class="container py-5">

    {{-- Header --}}
    <div class="mb-4">

        <h2 class="heading">
            Add Assessment
        </h2>

        <p class="text-muted">
            Create a new assessment for an available course.
        </p>

    </div>

    {{-- Main Card --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            {{-- Validation Errors --}}
            @if($errors->any())

                <div class="alert alert-danger alert-dismissible fade show">

                    <strong>Please correct the following errors:</strong>

                    <ul class="mb-0 mt-2">

                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>

                </div>

            @endif

            {{-- Add Assessment Form --}}
            <form action="{{ route('admin.assessments.store') }}"
                  method="POST">

                @csrf

                <div class="row g-3">

                    {{-- Assessment Code --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Assessment Code <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="assessment_code"
                               class="form-control @error('assessment_code') is-invalid @enderror"
                               value="{{ old('assessment_code') }}"
                               placeholder="e.g. ASM-001"
                               maxlength="50"
                               required>

                        @error('assessment_code')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Assessment Title --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Assessment Title <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="assessment_title"
                               class="form-control @error('assessment_title') is-invalid @enderror"
                               value="{{ old('assessment_title') }}"
                               placeholder="Enter assessment title"
                               required>

                        @error('assessment_title')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Course --}}
                    <div class="col-md-12">

                        <label for="course_id" class="form-label fw-semibold">
                            Course <span class="text-danger">*</span>
                        </label>

                        <select name="course_id"
                                id="course_id"
                                class="form-select @error('course_id') is-invalid @enderror"
                                required>

                            <option value="">Select Course</option>

                            @forelse($courses as $course)

                                <option value="{{ $course->course_id }}"
                                    {{ old('course_id') == $course->course_id ? 'selected' : '' }}>

                                    {{ $course->course_code }} - {{ $course->course_name }}

                                </option>

                            @empty

                                <option value="" disabled>No courses available</option>

                            @endforelse

                        </select>

                        @error('course_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Description --}}
                    <div class="col-md-12">

                        <label class="form-label fw-semibold">
                            Assessment Description
                        </label>

                        <textarea name="description"
                                  rows="4"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Enter assessment description...">{{ old('description') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Assessment Type --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Assessment Type <span class="text-danger">*</span>
                        </label>

                        <select name="assessment_type"
                                class="form-select"
                                required>

                            <option value="multiple_choice"
                                {{ old('assessment_type', 'multiple_choice') == 'multiple_choice' ? 'selected' : '' }}>

                                Multiple Choice

                            </option>

                        </select>

                    </div>


                    {{-- Passing Score --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Passing Score (%) <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="passing_score"
                               class="form-control @error('passing_score') is-invalid @enderror"
                               value="{{ old('passing_score', 75) }}"
                               min="0"
                               max="100"
                               step="0.01"
                               placeholder="e.g. 75"
                               required>

                        @error('passing_score')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <small class="text-muted">
                            Enter the required passing percentage (0–100%).
                        </small>

                    </div>


                    {{-- Status --}}
                    <div class="col-md-12">

                        <label class="form-label fw-semibold">
                            Assessment Status <span class="text-danger">*</span>
                        </label>

                        <select name="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required>

                            <option value="Draft"
                                {{ old('status', 'Draft') == 'Draft' ? 'selected' : '' }}>

                                Draft

                            </option>

                            <option value="Published"
                                {{ old('status') == 'Published' ? 'selected' : '' }}>

                                Published

                            </option>

                        </select>

                        @error('status')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <small class="text-muted">
                            Draft assessments are saved but not yet published.
                        </small>

                    </div>

                </div>


                {{-- Buttons --}}
                <div class="d-flex justify-content-end gap-2 mt-4">

                    <a href="{{ route('admin.assessments.assessment') }}"
                       class="btn btn-outline-secondary">

                        <i class="bi bi-arrow-left me-1"></i>
                        Cancel

                    </a>

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="bi bi-save me-1"></i>
                        Save Assessment

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@push('styles')
<style>
    .form-select {
        color: #212529 !important;
        background-color: #fff !important;
    }

    .form-select option {
        color: #212529 !important;
        background-color: #fff !important;
    }
</style>
@endpush

@endsection

