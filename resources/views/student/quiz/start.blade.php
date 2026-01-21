@extends('student.layouts.app')

@section('title', 'Start Quiz')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <!-- Quiz Information Card -->
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Quiz Information</h4>
                </div>
                <div class="card-body p-4">
                    
                    <h3 class="mb-4">{{ $quiz->quiz_name }}</h3>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <strong>Class:</strong> 
                            <span class="badge bg-info">{{ $quiz->class->name }}</span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Date:</strong> 
                            {{ $quiz->quiz_date->format('M d, Y') }}
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Duration:</strong> 
                            <span class="badge bg-warning">{{ $quiz->duration }} minutes</span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Total Questions:</strong> 
                            <span class="badge bg-secondary">{{ $quiz->questions->count() }}</span>
                        </div>
                    </div>

                    <hr>

                    <h5 class="mb-3">Instructions: </h5>
                    <ul class="mb-4">
                        <li>You have <strong>{{ $quiz->duration }} minutes</strong> to complete this quiz</li>
                        {{-- <li>Each question has <strong>4 options</strong>, select one answer</li> --}}
                       
                    </ul>

                    <div class="alert alert-warning">
                        <strong>Important:</strong> Once you start the quiz, you must complete it within the time limit. Your answers will be automatically submitted when time runs out.
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('student.dashboard') }}" class="btn btn-secondary">
                            Cancel
                        </a>
                        <a href="{{ route('student.quiz.take', $quiz) }}" class="btn btn-primary btn-lg">
                            Begin Quiz
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection