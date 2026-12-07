
@extends('layouts.app')

@section('title', 'Question Management')

@section('content')

<div class="container py-5">

    {{-- Header --}}
    <div class="mb-4">
        <h2 class="heading">Question Management</h2>

        <p class="text-muted">
            Manage the questions and answer choices for this assessment.
        </p>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Assessment Information --}}
    <div class="card border-0 shadow-sm heading-card mb-4">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <h5 class="fw-bold mb-1">
                        {{ $assessment->assessment_title }}
                    </h5>

                    <small class="text-muted">
                        Assessment Code: {{ $assessment->assessment_code }}
                    </small>

                    <div class="mt-2">
                        <span class="badge bg-primary">
                            {{ $questions->count() }} Questions
                        </span>
                    </div>
                </div>

                <a href="{{ route('admin.assessments.questions.add', $assessment->assessment_id) }}"
                   class="btn btn-primary">

                    <i class="bi bi-plus-circle me-1"></i>
                    Add Question

                </a>

            </div>

        </div>
    </div>

    {{-- Questions --}}
    @forelse($questions as $index => $question)

        <div class="card border-0 shadow-sm mb-3">

            <div class="card-body">
                
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                    <div class="pe-3">

                        <span class="badge bg-secondary mb-2">
                            Question {{ $index + 1 }}
                        </span>

                        <h5 class="fw-semibold">
                            {{ $question->question_text }}
                        </h5>

                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">

                        {{-- Points --}}
                        <span class="badge bg-info text-dark">
                            {{ number_format($question->points, 2) }}
                            {{ $question->points == 1 ? 'Point' : 'Points' }}
                        </span>

                        {{-- Edit --}}
                        <a href="{{ route(
                            'admin.assessments.questions.edit',
                            [
                                'assessment_id' => $assessment->assessment_id,
                                'question_id' => $question->question_id
                            ]
                        ) }}"
                        class="btn btn-sm btn-outline-primary"
                        title="Edit Question">

                            <i class="bi bi-pencil-square"></i>

                        </a>

                        {{-- Delete --}}
                        <form action="{{ route(
                            'admin.assessments.questions.delete',
                            [
                                'assessment_id' => $assessment->assessment_id,
                                'question_id' => $question->question_id
                            ]
                        ) }}"
                        method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this question? This will also delete its answer choices.');">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-sm btn-outline-danger"
                                    title="Delete Question">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </div>

                </div>


                <hr>

                <div class="row g-2">

                    @foreach($question->choices as $choice)

                        <div class="col-md-6">

                            <div class="border rounded p-3
                                {{ $choice->is_correct ? 'border-success bg-success-subtle' : '' }}">

                                <div class="d-flex justify-content-between align-items-center">

                                    <span>
                                        {{ chr(64 + $choice->order_number) }}.
                                        {{ $choice->choice_text }}
                                    </span>

                                    @if($choice->is_correct)
                                        <span class="badge bg-success">
                                            Correct Answer
                                        </span>
                                    @endif

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

    @empty

        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">

                <i class="bi bi-clipboard-x fs-1 text-muted"></i>

                <h5 class="mt-3">No Questions Yet</h5>

                <p class="text-muted">
                    Start adding questions to this assessment.
                </p>

                <a href="{{ route('admin.assessments.questions.add', $assessment->assessment_id) }}"
                   class="btn btn-primary">

                    <i class="bi bi-plus-circle me-1"></i>
                    Add First Question

                </a>

            </div>
        </div>

    @endforelse

    {{-- Back Button --}}
    <div class="d-flex justify-content-end mt-4">

        <a href="{{ route('admin.assessments.assessment') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Back to Assessments

        </a>

    </div>

</div>

@endsection