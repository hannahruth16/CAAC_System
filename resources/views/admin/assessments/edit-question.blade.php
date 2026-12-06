
@extends('layouts.app')

@section('title', 'Edit Assessment Question')

@section('content')

<div class="container py-5">

    {{-- Header --}}
    <div class="mb-4">

        <h2 class="heading">
            Edit Assessment Question
        </h2>

        <p class="text-muted">
            Update the question and its corresponding answer choices.
        </p>

    </div>

    {{-- Assessment Information --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <h5 class="fw-bold mb-1">
                {{ $assessment->assessment_title }}
            </h5>

            <small class="text-muted">
                Assessment Code: {{ $assessment->assessment_code }}
            </small>

        </div>

    </div>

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

    {{-- Edit Question Form --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <form action="{{ route(
                'admin.assessments.questions.update',
                [
                    'assessment_id' => $assessment->assessment_id,
                    'question_id' => $question->question_id
                ]
            ) }}"
            method="POST">

                @csrf
                @method('PUT')

                {{-- Question --}}
                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Question <span class="text-danger">*</span>
                    </label>

                    <textarea name="question_text"
                              rows="3"
                              class="form-control @error('question_text') is-invalid @enderror"
                              placeholder="Enter your question..."
                              required>{{ old('question_text', $question->question_text) }}</textarea>

                    @error('question_text')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Points --}}
                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Points <span class="text-danger">*</span>
                    </label>

                    <input type="number"
                           name="points"
                           class="form-control @error('points') is-invalid @enderror"
                           value="{{ old('points', $question->points) }}"
                           min="0.01"
                           step="0.01"
                           required>

                    @error('points')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <hr>

                {{-- Answer Choices --}}
                <h5 class="fw-bold mb-2">
                    Answer Choices
                </h5>

                <p class="text-muted small">
                    Update the answer choices and select the correct answer.
                </p>

                @php
                    $letters = ['A', 'B', 'C', 'D', 'E', 'F'];

                    $existingChoices = $question->choices
                        ->sortBy('order_number')
                        ->values();

                    $oldChoices = old('choices');

                    $choices = is_array($oldChoices)
                        ? array_values($oldChoices)
                        : $existingChoices->pluck('choice_text')->all();

                    $correctChoice = old(
                        'correct_choice',
                        $existingChoices->search(
                            fn($choice) => $choice->is_correct
                        )
                    );
                @endphp

                @foreach($choices as $index => $choice)

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Option {{ $letters[$index] ?? ($index + 1) }}
                            <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">

                            <div class="input-group-text">

                                <input type="radio"
                                       name="correct_choice"
                                       value="{{ $index }}"
                                       {{ (string) $correctChoice === (string) $index ? 'checked' : '' }}
                                       required>

                            </div>

                            <input type="text"
                                   name="choices[{{ $index }}]"
                                   class="form-control"
                                   value="{{ $choice }}"
                                   maxlength="1000"
                                   placeholder="Enter answer choice..."
                                   required>

                        </div>

                    </div>

                @endforeach

                <div class="alert alert-info small">

                    <i class="bi bi-info-circle me-1"></i>

                    Select the radio button beside the correct answer.

                </div>

                {{-- Buttons --}}
                <div class="d-flex justify-content-end gap-2 mt-4">

                    <a href="{{ route(
                        'admin.assessments.questions',
                        $assessment->assessment_id
                    ) }}"
                    class="btn btn-outline-secondary">

                        <i class="bi bi-arrow-left me-1"></i>
                        Cancel

                    </a>

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="bi bi-save me-1"></i>
                        Update Question

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection