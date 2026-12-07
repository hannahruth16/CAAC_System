@extends('layouts.app')

@section('title', 'Assessment Result')

@section('content')

<div class="container-fluid py-4">

    {{-- PAGE HEADER --}}
    <div class="card border-0 shadow-sm heading-card mb-4">
        <div class="card-body p-4">

            <h3 class="fw-bold mb-2" style="color: #00441b;">
                <i class="bi bi-award me-2"></i>
                Assessment Result
            </h3>

            <p class="text-muted mb-0">
                View your assessment score and result.
            </p>

        </div>
    </div>

    <!-- {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif -->

    {{-- RESULT SUMMARY --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4 text-center">

            @if($attempt->result === 'Passed')

                <i class="bi bi-patch-check-fill text-success"
                   style="font-size: 4rem;"></i>

                <h3 class="fw-bold text-success mt-3">
                    Congratulations! You Passed!
                </h3>

                <p class="text-muted">
                    You have successfully passed this course assessment.
                </p>

            @else

                <i class="bi bi-exclamation-circle-fill text-danger"
                   style="font-size: 4rem;"></i>

                <h3 class="fw-bold text-danger mt-3">
                    Assessment Not Passed
                </h3>

                <p class="text-muted">
                    You did not meet the required passing score.
                    You may take another attempt.
                </p>

            @endif

            <div class="row justify-content-center mt-4">

                <div class="col-md-3 col-6 mb-3">
                    <div class="border rounded-3 p-3">
                        <small class="text-muted d-block">Your Score</small>
                        <h2 class="fw-bold mb-0">
                            {{ number_format($attempt->score_percentage, 2) }}%
                        </h2>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="border rounded-3 p-3">
                        <small class="text-muted d-block">Passing Score</small>
                        <h2 class="fw-bold mb-0">
                            {{ number_format($attempt->assessment->passing_score, 2) }}%
                        </h2>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="border rounded-3 p-3">
                        <small class="text-muted d-block">Points Earned</small>
                        <h2 class="fw-bold mb-0">
                            {{ number_format($attempt->earned_points, 2) }}
                            /
                            {{ number_format($attempt->total_points, 2) }}
                        </h2>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="border rounded-3 p-3">
                        <small class="text-muted d-block">Attempt Number</small>
                        <h2 class="fw-bold mb-0">
                            {{ $attempt->attempt_number }}
                        </h2>
                    </div>
                </div>

            </div>

            <span class="badge {{ $attempt->result === 'Passed' ? 'bg-success' : 'bg-danger' }} fs-6 mt-2">
                {{ $attempt->result }}
            </span>

        </div>

    </div>

    {{-- ASSESSMENT DETAILS --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                {{ $attempt->assessment->assessment_title }}
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Submitted At</small>
                    <strong>
                        {{ $attempt->submitted_at?->format('F d, Y h:i A') }}
                    </strong>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Total Questions</small>
                    <strong>{{ $attempt->total_questions }}</strong>
                </div>

            </div>

        </div>

    </div>


{{-- QUESTION REVIEW --}}
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-white py-3">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

            <div>
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-card-checklist me-2"></i>
                    Assessment Question Review
                </h5>

                <small class="text-muted">
                    Review your answers and the correct answers for this attempt.
                </small>
            </div>

            <span class="badge bg-primary">
                {{ $attempt->answers->count() }} Questions
            </span>

        </div>

    </div>

    <div class="card-body p-4">

        @foreach($attempt->selectedQuestions as $index => $selection)

            @php
                $question = $selection->question;

                $answer = $attempt->answers->firstWhere(
                    'question_id',
                    $question->question_id
                );

                $selectedChoice = $answer?->choice;

                $correctChoice = $question->choices->firstWhere(
                    'is_correct',
                    true
                );

                $isCorrect = (bool) ($answer?->is_correct);
            @endphp

            <div class="border rounded-3 p-4 mb-4">

                {{-- QUESTION HEADER --}}
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">

                    <span class="badge bg-secondary">
                        Question {{ $index + 1 }}
                    </span>

                    <div class="d-flex align-items-center gap-2">

                        <span class="badge bg-info text-dark">
                            {{ number_format($question->points, 2) }}
                            {{ (float) $question->points == 1.0 ? 'Point' : 'Points' }}
                        </span>

                        @if($isCorrect)
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle me-1"></i>
                                Correct
                            </span>
                        @else
                            <span class="badge bg-danger">
                                <i class="bi bi-x-circle me-1"></i>
                                Incorrect
                            </span>
                        @endif

                    </div>

                </div>

                {{-- QUESTION --}}
                <h6 class="fw-bold mb-4">
                    {{ $question->question_text }}
                </h6>

                {{-- ANSWER CHOICES --}}
                <div class="d-flex flex-column gap-2">

                    @foreach($question->choices as $choice)

                        @php
                            $isSelected = $selectedChoice &&
                                (int) $selectedChoice->choice_id ===
                                (int) $choice->choice_id;

                            $isCorrectChoice = (bool) $choice->is_correct;
                        @endphp

                        <div class="border rounded-3 p-3
                            {{ $isCorrectChoice ? 'border-success bg-success-subtle' : '' }}
                            {{ $isSelected && !$isCorrectChoice ? 'border-danger bg-danger-subtle' : '' }}">

                            <div class="d-flex justify-content-between align-items-center gap-2">

                                <span>

                                    {{ chr(64 + $choice->order_number) }}.

                                    {{ $choice->choice_text }}

                                </span>

                                <div class="d-flex gap-2 flex-wrap">

                                    @if($isSelected)
                                        <span class="badge bg-primary">
                                            Your Answer
                                        </span>
                                    @endif

                                    @if($isCorrectChoice)
                                        <span class="badge bg-success">
                                            Correct Answer
                                        </span>
                                    @endif

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                {{-- POINTS EARNED --}}
                <div class="d-flex justify-content-between align-items-center border-top mt-3 pt-3">

                    <small class="text-muted">
                        Points Earned
                    </small>

                    <strong class="{{ $isCorrect ? 'text-success' : 'text-danger' }}">

                        {{ number_format($answer?->points_earned ?? 0, 2) }}

                        /
                        {{ number_format($question->points, 2) }}

                    </strong>

                </div>

            </div>

        @endforeach

    </div>

</div>

    {{-- ACTIONS --}}
    <div class="d-flex flex-wrap gap-2">

        @if($attempt->result === 'Failed')

            <form method="POST"
                  action="{{ route('user.assessments.start', $attempt->assessment_id) }}">

                @csrf

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-arrow-repeat me-1"></i>
                    Retake Assessment
                </button>

            </form>

        @endif

        <a href="{{ route('user.assessments.index', $attempt->assessment->course_id) }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Back to Assessments

        </a>

    </div>

</div>

@endsection