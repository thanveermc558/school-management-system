@extends('student.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">
    
    <!-- Welcome Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Welcome back, {{ auth()->user()->name }}</h3>
            <p class="text-muted mb-0">
                Class: <span class="badge bg-info">{{ auth()->user()->class->name }}</span>
                <span class="ms-2">Student ID: <span class="badge bg-secondary">{{ auth()->user()->student_id }}</span></span>
            </p>
        </div>
        <div>
            <span class="text-muted">{{ now()->format('l, M d, Y') }}</span>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary h-100">
                <div class="card-body text-center">
                    <div class="mb-2">
                        <svg width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M8.211 2.047a.5.5 0 0 0-.422 0l-7.5 3.5a.5.5 0 0 0 .025.917l7.5 3a. 5.5 0 0 0 .372 0L14 7.14V13a1 1 0 0 0-1 1v2h3v-2a1 1 0 0 0-1-1V6.739l. 686-.275a.5.5 0 0 0 .025-.917l-7.5-3.5Z"/>
                        </svg>
                    </div>
                    <h2 class="fw-bold">{{ $totalAttempts }}</h2>
                    <p class="mb-0">Quizzes Taken</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success h-100">
                <div class="card-body text-center">
                    <div class="mb-2">
                        <svg width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a. 75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z"/>
                        </svg>
                    </div>
                    <h2 class="fw-bold">{{ number_format($averageScore, 1) }}%</h2>
                    <p class="mb-0">Average Score</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-info h-100">
                <div class="card-body text-center">
                    <div class="mb-2">
                        <svg width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M9. 669. 864 8 0 6.331.864l-1.858.282-. 842 1.68-1.337 1.32L2.6 6l-. 306 1.854 1.337 1.32.842 1.68 1.858.282L8 12l1.669-.864 1.858-.282.842-1.68 1.337-1.32L13.4 6l.306-1.854-1.337-1.32-.842-1.68L9.669.864zm1.196 1.193.684 1.365 1.086 1.072L12.387 6l.248 1.506-1.086 1.072-. 684 1.365-1.51. 229L8 10.874l-1.355-. 702-1.51-.229-. 684-1.365-1.086-1.072L3.614 6l-.25-1.506 1.087-1.072.684-1.365 1.51-.229L8 1.126l1.356.702 1.509.229z"/>
                            <path d="M4 11. 794V16l4-1 4 1v-4.206l-2.018.306L8 13.126 6.018 12.1 4 11.794z"/>
                        </svg>
                    </div>
                    <h2 class="fw-bold">{{ $passedQuizzes }}</h2>
                    <p class="mb-0">Quizzes Passed</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning h-100">
                <div class="card-body text-center">
                    <div class="mb-2">
                        <svg width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M5.5 2A3.5 3.5 0 0 0 2 5.5v5A3.5 3.5 0 0 0 5.5 14h5a3.5 3.5 0 0 0 3.5-3.5V8a.5.5 0 0 1 1 0v2.5a4.5 4.5 0 0 1-4.5 4.5h-5A4.5 4.5 0 0 1 1 10.5v-5A4.5 4.5 0 0 1 5.5 1H8a.5.5 0 0 1 0 1H5.5z"/>
                            <path d="M16 3a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                        </svg>
                    </div>
                    <h2 class="fw-bold">{{ $availableQuizzes->where('attempted', false)->count() }}</h2>
                    <p class="mb-0">Available Quizzes</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Available Quizzes -->
    <div class="card shadow mb-4">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Available Quizzes</h5>
            <span class="badge bg-light text-dark">{{ $availableQuizzes->count() }} Total</span>
        </div>
        <div class="card-body">
            @if($availableQuizzes->isEmpty())
                <div class="text-center py-5">
                    <svg width="64" height="64" fill="currentColor" class="text-muted mb-3" viewBox="0 0 16 16">
                        <path d="M5 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm4 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/>
                        <path d="m2.165 15.803. 02-.004c1.83-.363 2.948-.842 3.468-1.105A9.06 9.06 0 0 0 8 15c4.418 0 8-3.134 8-7s-3.582-7-8-7-8 3.134-8 7c0 1.76.743 3.37 1.97 4.6a10.437 10.437 0 0 1-.524 2.318l-.003.011a10.722 10.722 0 0 1-.244.637c-.079.186.074.394.273.362a21.673 21.673 0 0 0 .693-.125zm.8-3.108a1 1 0 0 0-.287-.801C1.618 10.83 1 9.468 1 8c0-3.192 3.004-6 7-6s7 2.808 7 6c0 3.193-3.004 6-7 6a8.06 8.06 0 0 1-2.088-.272 1 1 0 0 0-.711.074c-.387.196-1.24.57-2.634.893a10.97 10.97 0 0 0 . 398-2z"/>
                    </svg>
                    <h5 class="text-muted">No quizzes available</h5>
                    <p class="text-muted">Check back later for new quizzes from your teachers</p>
                </div>
            @else
                <div class="row g-3">
                    @foreach($availableQuizzes as $item)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 {{ $item['attempted'] ? 'border-success' : 'border-primary' }}">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h6 class="card-title mb-0">{{ $item['quiz']->quiz_name }}</h6>
                                        @if($item['attempted'])
                                            <span class="badge bg-success">✓ Completed</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @endif
                                    </div>

                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">
                                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16" class="me-1">
                                                <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-. 868L8 8.71V3.5z"/>
                                                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/>
                                            </svg>
                                            <strong>Date:</strong> {{ $item['quiz']->quiz_date->format('M d, Y') }}
                                        </small>
                                        <small class="text-muted d-block mb-1">
                                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16" class="me-1">
                                                <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V2zm8.5 9.5a.5.5 0 0 0-1 0V14a.5.5 0 0 0 1 0v-2.5zm3 0a.5.5 0 0 0-1 0V14a.5.5 0 0 0 1 0v-2.5zm-6-3a.5.5 0 0 0-1 0V14a.5.5 0 0 0 1 0V8.5zm3 0a.5.5 0 0 0-1 0V14a.5.5 0 0 0 1 0V8.5zm6-3. 5a.5.5 0 0 0-1 0V14a.5.5 0 0 0 1 0V5z"/>
                                            </svg>
                                            <strong>Duration:</strong> {{ $item['quiz']->duration }} minutes
                                        </small>
                                        <small class="text-muted d-block">
                                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16" class="me-1">
                                                <path d="M5. 5 2A3.5 3.5 0 0 0 2 5.5v5A3.5 3.5 0 0 0 5.5 14h5a3.5 3.5 0 0 0 3.5-3.5V8a.5.5 0 0 1 1 0v2.5a4.5 4.5 0 0 1-4.5 4.5h-5A4.5 4.5 0 0 1 1 10.5v-5A4.5 4.5 0 0 1 5.5 1H8a.5.5 0 0 1 0 1H5.5z"/>
                                            </svg>
                                            <strong>Questions:</strong> {{ $item['quiz']->questions->count() }}
                                        </small>
                                    </div>

                                    @if($item['attempted'])
                                        <div class="alert alert-success mb-3 py-2">
                                            <strong>Your Score:</strong> 
                                            <span class="badge bg-success ms-2">{{ $item['attempt']->score }}%</span>
                                        </div>
                                        <a href="{{ route('student.quiz.result', $item['attempt']) }}" class="btn btn-sm btn-outline-success w-100">
                                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" class="me-1">
                                                <path d="M1 2. 5A1.5 1.5 0 0 1 2.5 1h3A1.5 1.5 0 0 1 7 2.5v3A1.5 1.5 0 0 1 5.5 7h-3A1.5 1.5 0 0 1 1 5.5v-3zM2.5 2a.5.5 0 0 0-.5.5v3a. 5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3zm6.5.5A1.5 1.5 0 0 1 10.5 1h3A1.5 1.5 0 0 1 15 2.5v3A1.5 1.5 0 0 1 13.5 7h-3A1.5 1.5 0 0 1 9 5.5v-3zm1.5-.5a.5.5 0 0 0-.5.5v3a. 5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3zM1 10.5A1.5 1.5 0 0 1 2.5 9h3A1.5 1.5 0 0 1 7 10.5v3A1.5 1.5 0 0 1 5.5 15h-3A1.5 1.5 0 0 1 1 13.5v-3zm1.5-.5a.5.5 0 0 0-. 5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-. 5h-3zm6.5.5A1.5 1.5 0 0 1 10.5 9h3a1.5 1.5 0 0 1 1.5 1.5v3a1.5 1.5 0 0 1-1.5 1.5h-3A1.5 1.5 0 0 1 9 13.5v-3zm1.5-.5a.5.5 0 0 0-.5.5v3a. 5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3z"/>
                                            </svg>
                                            View Results
                                        </a>
                                    @else
                                        <a href="{{ route('student.quiz.start', $item['quiz']) }}" class="btn btn-primary w-100">
                                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" class="me-1">
                                                <path d="m11.596 8.697-6.363 3.692c-.54.313-1.233-.066-1.233-.697V4.308c0-.63.692-1.01 1.233-.696l6.363 3.692a.802.802 0 0 1 0 1.393z"/>
                                            </svg>
                                            Start Quiz
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Quiz Results -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Recent Quiz Results</h5>
            <span class="badge bg-light text-dark">{{ $recentAttempts->count() }} Results</span>
        </div>
        <div class="card-body">
            @if($recentAttempts->isEmpty())
                <div class="text-center py-5 text-muted">
                    <svg width="64" height="64" fill="currentColor" class="mb-3" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                        <path d="M5 6.5a. 5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-. 5zm-. 5 2a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1h-5zm0 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1h-3z"/>
                    </svg>
                    <h5>No quiz attempts yet</h5>
                    <p>Your recent quiz results will appear here</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Quiz Name</th>
                                <th class="text-center">Score</th>
                                <th class="text-center">Status</th>
                                <th>Date Taken</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentAttempts as $attempt)
                                <tr>
                                    <td>
                                        <strong>{{ $attempt->quiz->quiz_name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $attempt->quiz->class->name }}</small>
                                    </td>
                                    <td class="text-center">
                                        <h5 class="mb-0">
                                            <span class="badge bg-{{ $attempt->score >= 75 ? 'success' : ($attempt->score >= 50 ?  'info' : 'danger') }}">
                                                {{ $attempt->score }}%
                                            </span>
                                        </h5>
                                    </td>
                                    <td class="text-center">
                                        @if($attempt->score >= 75)
                                            <span class="badge bg-success">
                                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16" class="me-1">
                                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                                    <path d="M10.97 4.97a. 235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z"/>
                                                </svg>
                                                Excellent
                                            </span>
                                        @elseif($attempt->score >= 50)
                                            <span class="badge bg-info">
                                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16" class="me-1">
                                                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM5.496 6.033h.825c.138 0 .248-.113.266-.25.09-.656.54-1.134 1.342-1.134.686 0 1.314.343 1.314 1.168 0 .635-.374.927-.965 1.371-.673.489-1.206 1.06-1.168 1.987l.003.217a.25.25 0 0 0 .25.246h.811a.25.25 0 0 0 .25-.25v-.105c0-.718.273-. 927 1.01-1.486.609-.463 1.244-.977 1.244-2.056 0-1.511-1.276-2.241-2.673-2.241-1.267 0-2.655.59-2.75 2.286a.237.237 0 0 0 .241.247zm2.325 6.443c. 61 0 1.029-. 394 1.029-.927 0-.552-.42-.94-1.029-.94-.584 0-1.009.388-1.009.94 0 .533.425.927 1.01.927z"/>
                                                </svg>
                                                Pass
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16" class="me-1">
                                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                                    <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a. 5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
                                                </svg>
                                                Fail
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                         <small class="text-muted">
                                            {{ $attempt->created_at->format('M d, Y') }}
                                            <br>
                                            {{ $attempt->created_at->format('h:i A') }}
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('student.quiz.result', $attempt) }}" class="btn btn-sm btn-outline-primary">
                                            View Details
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection