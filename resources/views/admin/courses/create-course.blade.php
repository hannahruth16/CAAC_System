
@extends('layouts.app')

@section('title', 'Add Course')

@section('content')

<div class="container py-4">

    {{-- Header --}}
    <div class="mb-4">
        <h2 class="heading fw-bold">Add New Course</h2>
        <p class="text-muted mb-0">
            Create a course and provide the necessary learning information.
        </p>
    </div>

    <form action="{{ route('admin.courses.addCourse') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        {{-- COURSE INFORMATION --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-journal-plus me-2 text-primary"></i>
                    Course Information
                </h5>
            </div>

            <div class="card-body p-4">

                <div class="row g-3">

                    {{-- Course Code --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Course Code <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="course_code"
                               class="form-control @error('course_code') is-invalid @enderror"
                               value="{{ old('course_code') }}"
                               placeholder="e.g. CAAC-001"
                               required>

                        @error('course_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Course Name --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Course Name <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="course_name"
                               class="form-control @error('course_name') is-invalid @enderror"
                               value="{{ old('course_name') }}"
                               placeholder="Enter course name"
                               required>

                        @error('course_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Course Description <span class="text-danger">*</span>
                        </label>

                        <textarea name="course_description"
                                  class="form-control @error('course_description') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Provide a short course description..."
                                  required>{{ old('course_description') }}</textarea>

                        @error('course_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

            </div>
        </div>


        {{-- COURSE INTRODUCTION --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-file-text me-2 text-primary"></i>
                    Course Introduction
                </h5>
            </div>

            <div class="card-body p-4">

                <label class="form-label fw-semibold">
                    Introduction <span class="text-danger">*</span>
                </label>

                <textarea name="course_introduction"
                          class="form-control @error('course_introduction') is-invalid @enderror"
                          rows="7"
                          placeholder="Introduce your course. Explain what learners will learn, what the course covers, and what they can expect..."
                          required>{{ old('course_introduction') }}</textarea>

                <small class="text-muted">
                    Provide an overview of the course to help learners understand its purpose and content.
                </small>

                @error('course_introduction')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror

            </div>
        </div>


        {{-- COURSE BACKGROUND IMAGE --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-image me-2 text-primary"></i>
                    Course Background Image
                </h5>
            </div>

            <div class="card-body p-4">

                <label class="form-label fw-semibold">
                    Upload Course Image
                </label>

                <input type="file"
                       name="course_image"
                       id="courseImage"
                       class="form-control @error('course_image') is-invalid @enderror"
                       accept="image/jpeg,image/png,image/webp">

                <small class="text-muted">
                    Recommended: Landscape image (16:9). JPG, PNG, or WEBP. Maximum 5 MB.
                </small>

                @error('course_image')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror

                {{-- Image Preview --}}
                <div class="mt-3" id="imagePreviewContainer" style="display:none;">

                    <p class="fw-semibold small mb-2">Image Preview</p>

                    <img id="imagePreview"
                         src=""
                         alt="Course Image Preview"
                         class="img-fluid rounded border"
                         style="width:100%; max-height:300px; object-fit:cover;">

                    <button type="button"
                            class="btn btn-sm btn-outline-danger mt-2"
                            id="removeImage">
                        <i class="bi bi-trash me-1"></i>
                        Remove Image
                    </button>

                </div>

            </div>
        </div>


        {{-- COURSE SETTINGS --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-gear me-2 text-primary"></i>
                    Course Settings
                </h5>
            </div>

            <div class="card-body p-4">

                <div class="row g-3">

                    {{-- Status --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Course Status <span class="text-danger">*</span>
                        </label>

                        <select name="course_status"
                                class="form-select @error('course_status') is-invalid @enderror"
                                required>

                            <option value="">Select Course Status</option>

                            @foreach(['Draft', 'Publish'] as $status)
                                <option value="{{ $status }}"
                                    {{ old('course_status') == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach

                        </select>

                        @error('course_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Mandatory --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Is Mandatory <span class="text-danger">*</span>
                        </label>

                        <select name="is_mandatory"
                                class="form-select @error('is_mandatory') is-invalid @enderror"
                                required>

                            <option value="">Select Mandatory Status</option>

                            <option value="1" {{ old('is_mandatory') == '1' ? 'selected' : '' }}>
                                Yes
                            </option>

                            <option value="0" {{ old('is_mandatory') == '0' ? 'selected' : '' }}>
                                No
                            </option>

                        </select>

                        @error('is_mandatory')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Has Assessment --}}
<div class="col-md-6">

    <label class="form-label fw-semibold">
        Course Assessment
    </label>

    <div class="form-check form-switch mt-2">

        <input type="hidden"
               name="has_assessment"
               value="0">

        <input
            class="form-check-input"
            type="checkbox"
            name="has_assessment"
            id="has_assessment"
            value="1"
            role="switch"
            {{ old('has_assessment', '1') == '1' ? 'checked' : '' }}
        >

        <label class="form-check-label fw-semibold"
               for="has_assessment">

            Enable Assessment

        </label>

    </div>

    <small class="text-muted">
        Enable this option if members must take an assessment
        after completing this course.
    </small>

    @error('has_assessment')
        <div class="text-danger small mt-1">
            {{ $message }}
        </div>
    @enderror

</div>

                    {{-- Amount --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Course Amount <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="course_amount"
                               class="form-control @error('course_amount') is-invalid @enderror"
                               value="{{ old('course_amount') }}"
                               placeholder="0.00"
                               min="0"
                               step="0.01"
                               required>

                        @error('course_amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Version --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Course Version <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="course_version"
                               class="form-control @error('course_version') is-invalid @enderror"
                               value="{{ old('course_version') }}"
                               placeholder="e.g. 1.0"
                               required>

                        @error('course_version')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

            </div>
        </div>


        {{-- BUTTONS --}}
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="{{ route('admin.courses.course-management') }}"
               class="btn btn-outline-secondary px-4">
                <i class="bi bi-x-circle me-1"></i>
                Cancel
            </a>

            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-1"></i>
                Save Course
            </button>

        </div>

    </form>

</div>


{{-- IMAGE PREVIEW SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('courseImage');
    const preview = document.getElementById('imagePreview');
    const container = document.getElementById('imagePreviewContainer');
    const removeButton = document.getElementById('removeImage');

    let currentImageUrl = null;

    input.addEventListener('change', function (event) {

        const file = event.target.files[0];

        if (!file) {
            return;
        }

        if (currentImageUrl) {
            URL.revokeObjectURL(currentImageUrl);
        }

        currentImageUrl = URL.createObjectURL(file);

        preview.src = currentImageUrl;
        container.style.display = 'block';
    });

    removeButton.addEventListener('click', function () {

        input.value = '';
        preview.src = '';
        container.style.display = 'none';

        if (currentImageUrl) {
            URL.revokeObjectURL(currentImageUrl);
            currentImageUrl = null;
        }
    });

});
</script>

@endsection