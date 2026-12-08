
@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<div class="container py-4">

    {{-- Header --}}
    <div class="mb-4">
        <h2 class="heading fw-bold">Edit Course</h2>
        <p class="text-muted mb-0">
            Update the information and details of this course.
        </p>
    </div>

    <form action="{{ route('admin.courses.updateCourse', $course->course_id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')


        {{-- COURSE INFORMATION --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-journal-text me-2 text-primary"></i>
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
                               value="{{ old('course_code', $course->course_code) }}"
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
                               value="{{ old('course_name', $course->course_name) }}"
                               placeholder="Enter course name"
                               required>

                        @error('course_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>


                    {{-- Course Description --}}
                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Course Description <span class="text-danger">*</span>
                        </label>

                        <textarea name="course_description"
                                  class="form-control @error('course_description') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Provide a short course description..."
                                  required>{{ old('course_description', $course->course_description) }}</textarea>

                        @error('course_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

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

                <label class="form-label fw-semibold">
                    Introduction <span class="text-danger">*</span>
                </label>

                <textarea name="course_introduction"
                          class="form-control @error('course_introduction') is-invalid @enderror"
                          rows="7"
                          placeholder="Introduce your course. Explain what learners will learn and what they can expect..."
                          required>{{ old('course_introduction', $course->course_introduction) }}</textarea>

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

            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-image me-2 text-primary"></i>
                    Course Background Image
                </h5>
            </div>

            <div class="card-body p-4">

                <label class="form-label fw-semibold">
                    Upload New Course Image
                </label>

                <input type="file"
                       name="course_image"
                       id="courseImage"
                       class="form-control @error('course_image') is-invalid @enderror"
                       accept="image/jpeg,image/png,image/webp">

                <small class="text-muted">
                    JPG, JPEG, PNG, or WEBP. Maximum file size: 5 MB.
                </small>

                @error('course_image')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror


                {{-- Current Image --}}
                @if($course->course_image)

                    <div class="mt-4" id="currentImageContainer">

                        <label class="form-label fw-semibold">
                            Current Course Image
                        </label>

                        <img src="{{ asset('storage/' . $course->course_image) }}"
                             id="currentImage"
                             alt="Current Course Image"
                             class="img-fluid rounded border"
                             style="width:100%; max-height:300px; object-fit:cover;">

                        <div class="mt-2">

                            <button type="button"
                                    class="btn btn-sm btn-outline-danger"
                                    id="removeCurrentImage">

                                <i class="bi bi-trash me-1"></i>
                                Remove Current Image

                            </button>

                            <input type="hidden"
                                   name="remove_course_image"
                                   id="removeCourseImage"
                                   value="0">

                        </div>

                    </div>

                @endif


                {{-- New Image Preview --}}
                <div class="mt-4"
                     id="imagePreviewContainer"
                     style="display:none;">

                    <label class="form-label fw-semibold">
                        New Image Preview
                    </label>

                    <img src=""
                         id="imagePreview"
                         alt="New Course Image Preview"
                         class="img-fluid rounded border"
                         style="width:100%; max-height:300px; object-fit:cover;">

                    <button type="button"
                            class="btn btn-sm btn-outline-danger mt-2"
                            id="removeNewImage">

                        <i class="bi bi-x-circle me-1"></i>
                        Cancel New Image

                    </button>

                </div>

            </div>
        </div>


        {{-- COURSE SETTINGS --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-gear me-2 text-primary"></i>
                    Course Settings
                </h5>
            </div>

            <div class="card-body p-4">

                <div class="row g-3">

                    {{-- Course Status --}}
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
                                    {{ old('course_status', $course->course_status) == $status ? 'selected' : '' }}>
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

                            <option value="1"
                                {{ (string) old('is_mandatory', $course->is_mandatory) === '1' ? 'selected' : '' }}>
                                Yes
                            </option>

                            <option value="0"
                                {{ (string) old('is_mandatory', $course->is_mandatory) === '0' ? 'selected' : '' }}>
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
                                {{ old('has_assessment', $course->has_assessment ? '1' : '0') == '1' ? 'checked' : '' }}
                            >

                            <label class="form-check-label fw-semibold"
                                for="has_assessment">

                                Enable Assessment

                            </label>

                        </div>

                        <small class="text-muted">
                            Enable or disable the assessment requirement for this course.
                        </small>

                        @error('has_assessment')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Course Amount --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Course Amount <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="course_amount"
                               class="form-control @error('course_amount') is-invalid @enderror"
                               value="{{ old('course_amount', $course->course_amount) }}"
                               placeholder="0.00"
                               min="0"
                               step="0.01"
                               required>

                        @error('course_amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>


                    {{-- Course Version --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Course Version <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="course_version"
                               class="form-control @error('course_version') is-invalid @enderror"
                               value="{{ old('course_version', $course->course_version) }}"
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
                Update Course

            </button>

        </div>

    </form>

</div>


{{-- IMAGE PREVIEW SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('courseImage');

    const preview = document.getElementById('imagePreview');

    const previewContainer = document.getElementById('imagePreviewContainer');

    const currentContainer = document.getElementById('currentImageContainer');

    const removeCurrentButton = document.getElementById('removeCurrentImage');

    const removeNewButton = document.getElementById('removeNewImage');

    const removeInput = document.getElementById('removeCourseImage');

    let currentImageUrl = null;


    // Preview newly selected image
    input.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            return;
        }

        // Check image size (5MB)
        if (file.size > 5 * 1024 * 1024) {
            alert('The selected image must not exceed 5 MB.');
            this.value = '';
            return;
        }

        if (currentImageUrl) {
            URL.revokeObjectURL(currentImageUrl);
        }

        currentImageUrl = URL.createObjectURL(file);

        preview.src = currentImageUrl;

        previewContainer.style.display = 'block';

        // A newly selected image replaces the removal request
        if (removeInput) {
            removeInput.value = '0';
        }

        if (currentContainer) {
            currentContainer.style.display = 'block';
        }

    });


    // Remove existing image
    if (removeCurrentButton) {

        removeCurrentButton.addEventListener('click', function () {

            if (confirm('Are you sure you want to remove the current course image?')) {

                removeInput.value = '1';

                currentContainer.style.display = 'none';

            }

        });

    }


    // Cancel newly selected image
    if (removeNewButton) {

        removeNewButton.addEventListener('click', function () {

            input.value = '';

            preview.src = '';

            previewContainer.style.display = 'none';

            if (currentImageUrl) {
                URL.revokeObjectURL(currentImageUrl);
                currentImageUrl = null;
            }

            if (removeInput) {
                removeInput.value = '0';
            }

            if (currentContainer) {
                currentContainer.style.display = 'block';
            }

        });

    }

});
</script>

@endsection
