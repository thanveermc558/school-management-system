<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
   
    public function index()
    {
        $totalQuizzes = Quiz::count();
        $totalAttempts = QuizAttempt::count();
        $totalStudents = User::whereHas('role', fn($q) => $q->where('name', 'student'))->count();
        $averageScore = QuizAttempt::avg('score') ?? 0;

        
        $recentAttempts = QuizAttempt::with(['user', 'quiz'])
            ->latest()
              ->take(10)
            ->get();

        
        $quizStats = Quiz::withCount('attempts')
            ->with('class')->get()
            ->map(function($quiz) {
                $avgScore = $quiz->attempts()->avg('score') ?? 0;
                 $passRate = $quiz->attempts()->where('score', '>=', 50)->count();
                $totalAttempts = $quiz->attempts()->count();
                
                return [
                    'quiz' => $quiz,
                    'avg_score' => round($avgScore, 2),
                    'pass_rate' => $totalAttempts > 0 ?  round(($passRate / $totalAttempts) * 100, 2) : 0,
                    'total_attempts' => $totalAttempts
                ];
            });

       
        $classStats = ClassModel::withCount('students')->get()->map(function($class) {
                $attempts = QuizAttempt::whereHas('user', function($q) use ($class) {
                    $q->where('class_id', $class->id);
                })->get();

                              $avgScore = $attempts->avg('score') ?? 0;

                return [
                    'class' => $class,
                    'avg_score' => round($avgScore, 2),
                    'total_attempts' => $attempts->count()
                ];
            });

        return view('admin.reports.index', compact(
            'totalQuizzes',
            'totalAttempts',
            'totalStudents',
            'averageScore',
            'recentAttempts',
            'quizStats',
            'classStats'

        ));
    }
}