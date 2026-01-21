@extends('admin.layouts.app')

@section('title', 'Reports')

@section('content')
<div class="container">

    <div class="mb-4">
        <h3>Reports & Analytics</h3>
        <p class="text-muted">Overview of quiz performance and student statistics</p>
    </div>

    
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary h-100">
                <div class="card-body text-center">
                      <h2 class="fw-bold">{{ $totalQuizzes }}</h2>
                    <p class="mb-0">Total Quizzes</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success h-100">
                <div class="card-body text-center">
                    <h2 class="fw-bold">{{ $totalAttempts }}</h2>
                    <p class="mb-0">Total Attempts</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-info h-100">
                <div class="card-body text-center">
                    <h2 class="fw-bold">{{ $totalStudents }}</h2>
                    <p class="mb-0">Total Students</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning h-100">
                <div class="card-body text-center">
                    <h2 class="fw-bold">{{ number_format($averageScore, 1) }}%</h2>
                    <p class="mb-0">Average Score</p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card shadow mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Quiz Performance</h5>
        </div>
        <div class="card-body">
            @if($quizStats->isEmpty())
                <p class="text-center text-muted py-4">No quiz data available</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Quiz Name</th>
                                <th>Class</th>
                                <th>Total Attempts</th>
                                <th>Average Score</th>
                                <th>Pass Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($quizStats as $stat)
                                <tr>
                                    <td>
                                        <strong>{{ $stat['quiz']->quiz_name }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $stat['quiz']->class->name }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $stat['total_attempts'] }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $stat['avg_score'] >= 50 ? 'success' : 'danger' }}">
                                            {{ $stat['avg_score'] }}%
                                        </span>
                                    </td>
                                    <td>
                                        <div class="progress" style="height: 25px;">
                                            <div class="progress-bar bg-{{ $stat['pass_rate'] >= 50 ? 'success' : 'danger' }}"  role="progressbar"   style="width: {{ $stat['pass_rate'] }}%" aria-valuenow="{{ $stat['pass_rate'] }}" aria-valuemin="0" aria-valuemax="100">
                                                {{ $stat['pass_rate'] }}%
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    
    <div class="card shadow mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Class Performance</h5>
        </div>
        <div class="card-body">
            @if($classStats->isEmpty())
                <p class="text-center text-muted py-4">No class data available</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Class</th>
                                  <th>Total Students</th>
                                  <th>Total Attempts</th>
                                <th>Average Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($classStats as $stat)
                                <tr>
                                    <td>
                                        <span class="badge bg-info">{{ $stat['class']->name }}</span>
                                       </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $stat['class']->students_count }}</span>
                                      </td>
                                    <td>
                                          <span class="badge bg-secondary">{{ $stat['total_attempts'] }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $stat['avg_score'] >= 50 ? 'success' : 'danger' }}">
                                            {{ $stat['avg_score'] }}%
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>


    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Recent Quiz Attempts</h5>
        </div>
        <div class="card-body">
            @if($recentAttempts->isEmpty())
                <p class="text-center text-muted py-4">No recent attempts</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Student</th>
                                <th>Quiz</th>
                                 <th>Score</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                               @foreach($recentAttempts as $attempt)
                                <tr>
                                    <td>{{ $attempt->user->name }}</td>
                                       <td>{{ $attempt->quiz->quiz_name }}</td>
                                    <td>
                                        <span class="badge bg-{{ $attempt->score >= 50 ? 'success' : 'danger' }}">
                                            {{ $attempt->score }}%
                                        </span>
                                    </td>
                                    <td>
                                          @if($attempt->score >= 75)
                                            <span class="badge bg-success">Excellent</span>
                                        @elseif($attempt->score >= 50)
                                            <span class="badge bg-info">Pass</span>
                                        @else
                                            <span class="badge bg-danger">Fail</span>
                                           @endif
                                    </td>
                                    <td>{{ $attempt->created_at->format('M d, Y H:i') }}</td>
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