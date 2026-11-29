
@extends('layouts.app')

@section('title', 'Mandatory Courses')

@section('content')

<div class="container-fluid">

    {{-- PAGE HEADER --}}
    <div class="card border-0 shadow-sm heading-card mb-4">
        <div class="card-body p-4">

            <h3 class="fw-bold mb-2" style="color: #00441b;">
                <i class="bi bi-bookmark-check me-2"></i>
                Mandatory Courses
            </h3>

            <p class="text-muted mb-0">
                View and complete the courses required by CAAC.
            </p>

        </div>
    </div>

    {{-- COURSE SUMMARY --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Courses</p>
                            <h3 class="fw-bold mb-0">
                                {{ $mandatory_courses->count() }}
                            </h3>
                        </div>
                        <i class="bi bi-book fs-1" style="color: #00441b;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Completed</p>
                            <h3 class="fw-bold text-success mb-0">0</h3>
                        </div>
                        <i class="bi bi-check-circle fs-1 text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Pending</p>
                            <h3 class="fw-bold text-warning mb-0">
                                {{ $mandatory_courses->count() }}
                            </h3>
                        </div>
                        <i class="bi bi-clock-history fs-1 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- COURSE LIST --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                <i class="bi bi-list-check me-2"></i>
                Required Courses
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Course Name</th>
                            <th>Description</th>
                            <th>Type</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($mandatory_courses as $course)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    {{ $course->course_name }}
                                </td>

                                <td>
                                    {{ $course->course_description }}
                                </td>

                                <td>
                                    <span class="badge bg-primary">
                                        Mandatory
                                    </span>
                                </td>

                                <td>
                                    <a href="#" class="btn btn-sm btn-primary">
                                        View Course
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    No mandatory courses found.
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
