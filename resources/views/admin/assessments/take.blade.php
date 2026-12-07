@extends('layouts.app')

@section('title', 'Take Assessment')

@section('content')

<div class="container-fluid py-4">

    {{-- PAGE HEADER --}}
    <div class="card border-0 shadow-sm heading-card mb-4">

        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <h3 class="fw-bold mb-2" style="color: #00441b;">
                        <i class="bi bi-pencil-square me-2"></i>
                        Take Assessment
                    </h3>

                    <p class="text-muted mb-0">
                        Read each question carefully and select your answer.
                    </p>
                </div>

                <span class="badge bg-success fs-6">
                    Attempt {{ $attempt->attempt_number }}
                </span>

            </div>

        </div>

    </div>


    {{-- ASSESSMENT INFORMATION --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4">

            <h4 class="fw-bold mb-2">
                {{ $attempt->assessment->assessment_title }}
            </h4>

            <p class="text-muted mb-3">
                {{ $attempt->assessment->description }}
            </p>

            <div class="d-flex flex-wrap gap-4">

                <div>
                    <small class="text-muted d-block">Total Questions</small>
                    <strong>{{ $totalQuestions }}</strong>
                </div>

                <div>
                    <small class="text-muted d-block">Passing Score</small>
                    <strong>
                        {{ number_format($attempt->assessment->passing_score, 2) }}%
                    </strong>
                </div>

                <div>
                    <small class="text-muted d-block">Maximum Points</small>
                    <strong>{{ number_format($totalPoints, 2) }}</strong>
                </div>

                <div>
                    <small class="text-muted d-block">Time Limit</small>
                    <strong>No Time Limit</strong>
                </div>

            </div>

        </div>

    </div>

    {{-- INSTRUCTIONS --}}
    <div class="alert alert-info border-0 shadow-sm">

        <h6 class="fw-bold">
            <i class="bi bi-info-circle me-2"></i>
            Assessment Instructions
        </h6>

        <ul class="mb-0">
            <li>Read each question carefully.</li>
            <li>Select only one answer for each question.</li>
            <li>Make sure all questions are answered before submission.</li>
            <li>You may review your answers before submitting.</li>
            <li>Your assessment will be automatically evaluated after submission.</li>
        </ul>

    </div>

    {{-- ASSESSMENT QUESTIONS --}}
    <form method="POST"
          action="{{ route('user.assessments.submit', $attempt->attempt_id) }}"
          id="assessmentForm">

        @csrf

        @foreach($questions as $index => $question)

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-start mb-3">

                        <h6 class="fw-bold mb-0">
                            Question {{ $index + 1 }}
                        </h6>

                        <span class="badge bg-light text-dark border">
                            {{ number_format($question['points'], 2) }}
                            {{ (float) $question['points'] === 1.0 ? 'Point' : 'Points' }}
                        </span>

                    </div>

                    <h5 class="mb-4">
                        {{ $question['question_text'] }}
                    </h5>

                    <div class="row">

                        @foreach($question['choices'] as $choice)

                            <div class="col-12 mb-3">

                                <label class="border rounded-3 p-3 d-flex align-items-center gap-3 w-100"
                                       style="cursor: pointer;">

                                    <input
                                        type="radio"
                                        class="form-check-input mt-0"
                                        name="answers[{{ $question['question_id'] }}]"
                                        value="{{ $choice['choice_id'] }}"
                                    >

                                    <span>
                                        {{ $choice['choice_text'] }}
                                    </span>

                                </label>

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>

        @endforeach


        {{-- SUBMISSION --}}
        <div class="card border-0 shadow-sm">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <div>
                        <h6 class="fw-bold mb-1">
                            Ready to Submit?
                        </h6>

                        <small class="text-muted">
                            Review your answers before submitting your assessment.
                        </small>
                    </div>

                    <button type="button"
                            class="btn btn-success btn-lg"
                            data-bs-toggle="modal"
                            data-bs-target="#submitAssessmentModal">

                        <i class="bi bi-send-check me-2"></i>
                        Submit Assessment

                    </button>

                </div>

            </div>

        </div>

    </form>

    {{-- SUBMISSION CONFIRMATION MODAL --}}
    <div class="modal fade"
        id="submitAssessmentModal"
        tabindex="-1"
        aria-labelledby="submitAssessmentLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content border-0 shadow">

                {{-- Modal Header --}}
                <div class="modal-header border-0 pb-0">

                    <h5 class="modal-title fw-bold text-success"
                        id="submitAssessmentLabel">

                        <i class="bi bi-exclamation-circle-fill me-2"></i>
                        Submit Assessment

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
                        <i class="bi bi-send-check text-success"
                        style="font-size: 3.5rem;">
                        </i>
                    </div>

                    <h5 class="fw-bold mb-2">
                        Are you sure you want to submit?
                    </h5>

                    <p class="text-muted mb-3">
                        You are about to submit your assessment:
                    </p>

                    <p class="fw-bold mb-3" style="color: #00441b;">
                        {{ $attempt->assessment->assessment_title }}
                    </p>

                    <div class="alert alert-warning border-0 text-start mb-0">

                        <i class="bi bi-exclamation-triangle-fill me-2"></i>

                        <strong>Important:</strong>

                        <p class="small mb-0 mt-1">
                            Once submitted, you cannot change or modify your answers.
                            Your assessment will be automatically evaluated.
                        </p>

                    </div>

                </div>

                {{-- Modal Footer --}}
                <div class="modal-footer border-0 justify-content-center pt-0">

                    <button type="button"
                            class="btn btn-outline-secondary px-4"
                            data-bs-dismiss="modal">

                        Review Answers

                    </button>

                    <button type="button"
                            class="btn btn-success px-4"
                            id="confirmSubmitAssessment">

                        <i class="bi bi-send-check me-1"></i>
                        Yes, Submit

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

<script>
    document.getElementById('confirmSubmitAssessment').addEventListener('click', function () {

        const submitButton = this;

        submitButton.disabled = true;

        submitButton.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2"></span>
            Submitting...
        `;

        document.getElementById('assessmentForm').submit();

    });
</script>

@endsection