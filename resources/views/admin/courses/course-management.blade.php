@extends('layouts.app')

@section('title', 'Course Management')

@section('content')

<div class="container py-5">

    {{-- Header --}}
    <div class="mb-4 d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h2 class="heading">
            Course Management
            </h2>

            <p class="text-muted">
                Manage and review available Courses and Trainings.
            </p>
        </div>

        {{-- Add Course Button --}}
        <a href="{{ route ('admin.courses.create-course') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Add Course
        </a>
           
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Main Card --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            {{-- Search --}}
            <form method="GET"
                  action="{{ route('admin.courses.course-management') }}"
                  class="row g-2 mb-4">

                <div class="col-md-8">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           class="form-control"
                           placeholder="Search course name or description...">
                </div>

                <div class="col-md-2">
                    <button type="submit"
                            class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>
                </div>

                <div class="col-md-2">
                    <a href="{{ route('admin.courses.course-management') }}"
                       class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset
                    </a>
                </div>

            </form>

            {{-- Course Table --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle registration-table">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Course Code</th>
                            <th>Course Name</th>
                            <th>Description</th>
                            <th>Date Created</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($recentCourses as $course)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $course->course_code }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $course->course_name }}
                                </td>

                                <td>
                                    {{ $course->course_description ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $course->created_at?->format('M d, Y') ?? 'N/A' }}
                                </td>

                                {{-- Action Buttons --}}
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1 flex-wrap">

                                        <a href="{{ route('admin.courses.viewCourse', $course->course_id) }}"
                                            class="btn btn-sm btn-outline-primary" title="View Course">
                                            <i class="bi bi-eye"></i>
                                            <!-- View -->
                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('admin.courses.editCourse', $course->course_id )}}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit Course">
                                            <i class="bi bi-pencil-square"></i>
                                            <!-- Edit -->
                                        </a>

                                        {{-- Delete --}}
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Delete Course"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteCourseModal{{ $course->course_id }}">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </div>

                                </td>

                                {{-- Delete Confirmation Modal --}}
                                <div class="modal fade"
                                    id="deleteCourseModal{{ $course->course_id }}"
                                    tabindex="-1"
                                    aria-labelledby="deleteCourseLabel{{ $course->course_id }}"
                                    aria-hidden="true">

                                    <div class="modal-dialog modal-dialog-centered">

                                        <div class="modal-content border-0 shadow">

                                            {{-- Modal Header --}}
                                            <div class="modal-header border-0 pb-0">
                                                <h5 class="modal-title fw-bold text-danger"
                                                    id="deleteCourseLabel{{ $course->course_id }}">
                                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                                    Delete Course
                                                </h5>

                                                <button type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal"
                                                        aria-label="Close">
                                                </button>
                                            </div>

                                            {{-- Modal Body --}}
                                            <div class="modal-body text-center py-4">

                                                <div class="mb-3">
                                                    <i class="bi bi-trash3 text-danger"
                                                    style="font-size: 3rem;">
                                                    </i>
                                                </div>

                                                <h6 class="fw-bold mb-2">
                                                    Are you sure you want to delete this course?
                                                </h6>

                                                <p class="text-muted mb-2">
                                                    You are about to delete:
                                                </p>

                                                <p class="fw-bold mb-3" style="color: #00441b;">
                                                    {{ $course->course_name }}
                                                </p>

                                                <p class="text-muted small mb-0">
                                                    This action cannot be undone.
                                                </p>

                                            </div>

                                            {{-- Modal Footer --}}
                                            <div class="modal-footer border-0 justify-content-center pt-0">

                                                <button type="button"
                                                        class="btn btn-outline-secondary px-4"
                                                        data-bs-dismiss="modal">
                                                    Cancel
                                                </button>

                                                <form action="{{ route('admin.courses.deleteCourse', $course->course_id) }}"
                                                    method="POST">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-danger px-4">
                                                        <i class="bi bi-trash me-1"></i>
                                                        Yes, Delete
                                                    </button>

                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6"
                                    class="text-center text-muted py-4">
                                    No courses found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection
