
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


{{-- QUESTION LIMIT CONFIGURATION --}}
<div class="card border-0 shadow-sm mb-4">

    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

            <div>
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-shuffle me-2"></i>
                    Randomized Question Settings
                </h5>

                <p class="text-muted mb-0">
                    Set how many questions will appear for each assessment attempt.
                </p>
            </div>

            <span class="badge bg-info text-dark">
                {{ $questions->count() }} Available Questions
            </span>

        </div>

        <form method="POST"
              action="{{ route('admin.assessments.questions.update-limit', $assessment->assessment_id) }}">

            @csrf
            @method('PUT')

            <div class="row align-items-end g-3">

                <div class="col-md-5">

                    <label class="form-label fw-semibold">
                        Number of Questions per Attempt
                    </label>

                    <input
                        type="number"
                        name="question_limit"
                        class="form-control @error('question_limit') is-invalid @enderror"
                        value="{{ old('question_limit', $assessment->question_limit) }}"
                        min="1"
                        max="{{ $questions->count() }}"
                        required
                    >

                    @error('question_limit')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="col-md-auto">

                    <button type="submit" class="btn btn-success">

                        <i class="bi bi-save me-1"></i>
                        Save Settings

                    </button>

                </div>

            </div>

            <div class="alert alert-light border mt-3 mb-0">

                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>

                    The system will randomly select
                    <strong>
                        {{ $assessment->question_limit ?? 'not yet configured' }}
                    </strong>
                    questions from the available question bank whenever a new attempt begins.
                </small>

            </div>

        </form>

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