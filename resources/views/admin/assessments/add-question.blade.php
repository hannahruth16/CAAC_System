
@extends('layouts.app')

@section('title', 'Add Assessment Question')

@section('content')

<div class="container py-5">

    {{-- Header --}}
    <div class="mb-4">
        <h2 class="heading">Add Assessment Question</h2>

        <p class="text-muted">
            Add a new question to the selected assessment.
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
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Add Question Form --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <form action="{{ route('admin.assessments.questions.store', $assessment->assessment_id) }}"
                  method="POST">

                @csrf

                {{-- Question --}}
                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Question <span class="text-danger">*</span>
                    </label>

                    <textarea name="question_text"
                              rows="3"
                              class="form-control"
                              placeholder="Enter your question..."
                              required>{{ old('question_text') }}</textarea>

                </div>

                {{-- Points --}}
                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Points <span class="text-danger">*</span>
                    </label>

                    <input type="number"
                           name="points"
                           class="form-control"
                           value="{{ old('points', 1) }}"
                           min="0.01"
                           step="0.01"
                           required>

                </div>

                <hr>

                {{-- Answer Choices --}}
                <h5 class="fw-bold mb-2">
                    Answer Choices
                </h5>

                <p class="text-muted small">
                    Enter the answer choices and select the correct answer.
                </p>

                @php
                    $letters = ['A', 'B', 'C', 'D'];
                @endphp

                @foreach($letters as $index => $letter)

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Option {{ $letter }}
                            <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">

                            <div class="input-group-text">
                                <input type="radio"
                                       name="correct_choice"
                                       value="{{ $index }}"
                                       aria-label="Mark option {{ $letter }} as correct"
                                       {{ old('correct_choice') !== null
                                            ? (old('correct_choice') == $index ? 'checked' : '')
                                            : ($index === 0 ? 'checked' : '') }}>
                            </div>

                            <input type="text"
                                   name="choices[{{ $index }}]"
                                   class="form-control"
                                   value="{{ old('choices.' . $index) }}"
                                   placeholder="Enter option {{ $letter }}..."
                                   maxlength="1000"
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

                    <a href="{{ route('admin.assessments.questions', $assessment->assessment_id) }}"
                       class="btn btn-outline-secondary">

                        <i class="bi bi-arrow-left me-1"></i>
                        Cancel

                    </a>

                    <button type="submit" class="btn btn-primary">

                        <i class="bi bi-save me-1"></i>
                        Save Question

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection