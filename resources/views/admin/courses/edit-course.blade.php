
@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<div class="container py-4">

    {{-- Header --}}
    <div class="mb-3">
        <h2 class="heading fw-bold">Edit Course</h2>
        <p class="text-muted mb-0">
            Update the information and details of this course.
        </p>
    </div>

    {{-- Course Form Card --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-pencil-square me-2 text-primary"></i>
                Course Information
            </h5>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('admin.courses.updateCourse', $course->course_id) }}"
                  method="POST">

                @csrf
                @method('PUT')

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
                               placeholder="Enter course code"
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
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Course Description <span class="text-danger">*</span>
                        </label>

                        <textarea name="course_description"
                                  class="form-control @error('course_description') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Enter course description"
                                  required>{{ old('course_description', $course->course_description) }}</textarea>

                        @error('course_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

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

                        {{-- Is Mandatory --}}
                        <label class="form-label fw-semibold mt-3">
                            Is Mandatory <span class="text-danger">*</span>
                        </label>

                        <select name="is_mandatory"
                                class="form-select @error('is_mandatory') is-invalid @enderror"
                                required>

                            <option value="">Select Mandatory Status</option>

                            @foreach(['1' => 'True', '0' => 'False'] as $value => $label)
                                <option value="{{ $value }}"
                                    {{ (string) old('is_mandatory', $course->is_mandatory) === (string) $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach

                        </select>

                        @error('is_mandatory')
                            <div class="invalid-feedback">{{ $message }}</div>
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
                               placeholder="Enter course amount"
                               value="{{ old('course_amount', $course->course_amount) }}"
                               min="0"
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
                               placeholder="Enter course version"
                               value="{{ old('course_version', $course->course_version) }}"
                               required>

                        @error('course_version')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- Buttons --}}
                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">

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
    </div>

</div>

@endsection
