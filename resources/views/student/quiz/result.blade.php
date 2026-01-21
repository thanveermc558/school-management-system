@extends('student.layouts.app')

@section('title', 'Quiz Result')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <!-- Result Summary Card -->
            <div class="card shadow mb-4">
                <div class="card-header bg-{{ $attempt->score >= 50 ? 'success' : 'danger' }} text-white">
                    <h4 class="mb-0">Quiz Result</h4>
                </div>
                <div class="card-body text-center p-5">
                    <h2 class="mb-3">{{ $attempt->quiz->quiz_name }}</h2>
                    
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <h1 class="display-3 fw-bold text-{{ $attempt->score >= 50 ? 'success' :  'danger' }}">
                                {{ $attempt->score }}%
                            </h1>
                            <p class="text-muted">Your Score</p>
                        </div>
                        <div class="col-md-3">
                            <h2 class="display-6">{{ $attempt->answers->where('is_correct', true)->count() }}</h2>
                            <p class="text-muted">Correct Answers</p>
                        </div>
                        <div class="col-md-3">
                            <h2 class="display-6">{{ $attempt->answers->where('is_correct', false)->count() }}</h2>
                            <p class="text-muted">Wrong Answers</p>
                        </div>
                        <div class="col-md-3">
                            <h2 class="display-6">{{ $attempt->quiz->questions->count() }}</h2>
                            <p class="text-muted">Total Questions</p>
                        </div>
                    </div>

                    <div class="alert alert-{{ $attempt->score >= 75 ? 'success' : ($attempt->score >= 50 ?  'info' : 'danger') }}">
                        <strong>
                            @if($attempt->score >= 75)
                                Excellent! You passed with flying colors!
                            @elseif($attempt->score >= 50)
                                Good job!  You passed the quiz.
                            @else
                                Keep practicing.  You can do better next time! 
                            @endif
                        </strong>
                    </div>

                    <p class="text-muted">
                        Completed on:  {{ $attempt->created_at->format('M d, Y H:i A') }}
                    </p>
                </div>
            </div>

            <!-- Detailed Answers -->
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Review Your Answers</h5>
                </div>
                <div class="card-body">
                    @foreach($attempt->answers as $index => $answer)
                        <div class="card mb-3 border-{{ $answer->is_correct ? 'success' : 'danger' }}">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h6>
                                        <span class="badge bg-primary">Q{{ $index + 1 }}</span>
                                        {{ $answer->question->question }}
                                    </h6>
                                    @if($answer->is_correct)
                                        <span class="badge bg-success">Correct</span>
                                    @else
                                        <span class="badge bg-danger">Wrong</span>
                                    @endif
                                </div>

                                <div class="mb-2">
                                    <strong>Your Answer:</strong>
                                    <span class="badge bg-{{ $answer->is_correct ? 'success' : 'danger' }}">
                                        {{ $answer->selected_answer }}
                                    </span>
                                </div>

                                @if(! $answer->is_correct)
                                    <div>
                                        <strong>Correct Answer:</strong>
                                        <span class="badge bg-success">
                                            {{ $answer->question->correct_answer }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            
            <div class="text-center mt-4 mb-5">
                <a href="{{ route('student.dashboard') }}" class="btn btn-primary btn-lg">
                    Back to Dashboard
                </a>
            </div>

        </div>
    </div>
</div>
@endsection