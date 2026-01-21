@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">
    <h3 class="mb-4">Dashboard Overview</h3>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body text-center">
                    <h2>  {{ $stats['total_students'] }}</h2>
                    <p class="mb-0">Total Students</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body text-center">
                <h2>{{ $stats['total_quizzes'] }}</h2>
                    <p class="mb-0">Total Quizzes</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body text-center">
                    <h2>{{ $stats['total_attempts'] }}</h2>
                    <p class="mb-0">Quiz Attempts</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body text-center">
                    <h2>{{ $stats['active_quizzes'] }}</h2>
                    <p class="mb-0">Active Quizzes</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Quick Actions</h5>
        </div>
        <div class="card-body">
             <a href="{{ route('admin.students.index') }}" class="btn btn-primary me-2">+ Add Student</a>
            <a href="{{ route('admin.quizzes.index') }}" class="btn btn-success me-2">+ Create Quiz</a>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-info">View Reports</a>
        </div>
    </div>
</div>
@endsection