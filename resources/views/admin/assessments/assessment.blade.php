
@extends('layouts.app')

@section('title', 'Assessment Management')

@section('content')

<div class="container py-5">

    {{-- Header --}}
    <div class="mb-4 d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h2 class="heading">
                Assessment Management
            </h2>

            <p class="text-muted">
                Manage and review available Assessments.
            </p>
        </div>
        {{-- Add Assessment Button --}}
        <a href="{{ route('admin.assessments.add') }}"
            class="btn btn-primary">

            <i class="bi bi-plus-circle me-1"></i>
            Add Assessment

        </a>

    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Main Card --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body">
            {{-- Search --}}
            <form method="GET"
                  action="{{ route('admin.assessments.assessment') }}"
                  class="row g-2 mb-4">

                <div class="col-md-8">

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           class="form-control"
                           placeholder="Search assessment title or description...">

                </div>

                <div class="col-md-2">

                    <button type="submit"
                            class="btn btn-primary w-100">

                        <i class="bi bi-search me-1"></i>
                        Search

                    </button>

                </div>

                <div class="col-md-2">

                    <a href="{{ route('admin.assessments.assessment') }}"
                       class="btn btn-outline-secondary w-100">

                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset

                    </a>

                </div>

            </form>

            {{-- Assessment Table --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle registration-table">

                    <thead class="table-light">

                        <tr>
                            <th>No.</th>
                            <th>Assessment Code</th>
                            <th>Assessment Title</th>
                            <th>Course</th>
                            <th>Description</th>
                            <th>Date Created</th>
                            <th class="text-center">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($assessments as $index => $assessment)

                            <tr>

                                {{-- Number --}}
                                <td>
                                    {{ $assessments->firstItem() + $index }}
                                </td>

                                {{-- Assessment Code --}}
                                <td>
                                    <strong>
                                        {{ $assessment->assessment_code }}
                                    </strong>
                                </td>

                                {{-- Assessment Title --}}
                                <td>
                                    {{ $assessment->assessment_title }}
                                </td>

                                {{-- Course --}}
                                <td>
                                    {{ $assessment->course->course_name ?? 'N/A' }}
                                </td>

                                {{-- Description --}}
                                <td>
                                    {{ $assessment->description ?? 'No description' }}
                                </td>

                                {{-- Date Created --}}
                                <td>
                                    {{ $assessment->created_at
                                        ? $assessment->created_at->format('M d, Y')
                                        : 'N/A' }}
                                </td>

                                {{-- Action --}}
                                <td class="text-center">

                                    <div class="d-flex justify-content-center gap-2">

                                        {{-- View --}}
                                        <a href="{{ route('admin.assessments.view', $assessment->assessment_id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="View Assessment">

                                            <i class="bi bi-eye"></i>

                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('admin.assessments.edit', $assessment->assessment_id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit Assessment">

                                            <i class="bi bi-pencil-square"></i>

                                        </a>

                                        {{-- Manage Questions --}}
                                        <a href="{{ route('admin.assessments.questions', $assessment->assessment_id) }}"
                                            class="btn btn-sm btn-outline-primary" 
                                            title="Manage Questions">

                                            <i class="bi bi-list-check"></i>
                                        </a>

                                        {{-- Delete --}}
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Delete Assessment"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteAssessmentModal{{ $assessment->assessment_id }}">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </div>

                                </td>

                                {{-- Delete Confirmation Modal --}}
                                <div class="modal fade"
                                    id="deleteAssessmentModal{{ $assessment->assessment_id }}"
                                    tabindex="-1"
                                    aria-labelledby="deleteAssessmentLabel{{ $assessment->assessment_id }}"
                                    aria-hidden="true">

                                    <div class="modal-dialog modal-dialog-centered">

                                        <div class="modal-content border-0 shadow">

                                            {{-- Modal Header --}}
                                            <div class="modal-header border-0 pb-0">

                                                <h5 class="modal-title fw-bold text-danger"
                                                    id="deleteAssessmentLabel{{ $assessment->assessment_id }}">

                                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                                    Delete Assessment

                                                </h5>

                                                <button type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal">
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
                                                    Are you sure you want to delete this assessment?
                                                </h6>

                                                <p class="text-muted mb-2">
                                                    You are about to delete:
                                                </p>

                                                <p class="fw-bold mb-1" style="color: #00441b;">
                                                    {{ $assessment->assessment_title }}
                                                </p>

                                                <small class="text-muted">
                                                    Assessment Code: {{ $assessment->assessment_code }}
                                                </small>

                                                <p class="text-muted small mt-3 mb-0">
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

                                                <form action="{{ route('admin.assessments.delete', $assessment->assessment_id) }}"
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

                                <td colspan="7" class="text-center py-5">

                                    <i class="bi bi-clipboard-x fs-1 text-muted"></i>

                                    <p class="text-muted mt-2 mb-0">
                                        No assessments found.
                                    </p>

                                </td>

                           </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            @if($assessments->hasPages())

                <div class="d-flex justify-content-end mt-3">

                    {{ $assessments->links() }}

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
