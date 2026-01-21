<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
 
    public function index()
    {
        $student = auth()->user();

        // Get available quizzes for student's class
        $availableQuizzes = Quiz::where('class_id', $student->class_id)
            ->where('status', 'active')
            ->where('quiz_date', '<=', Carbon::today())
            ->with('questions')
            ->get()
            ->map(function($quiz) use ($student) {
                $attempt = QuizAttempt::where('quiz_id', $quiz->id)
                    ->where('user_id', $student->id)
                    ->first();

                return [
                    'quiz' => $quiz,
                    'attempted' => $attempt ? true : false,
                    'attempt' => $attempt
                ];
            });

        // Get student's recent attempts
        $recentAttempts = QuizAttempt:: where('user_id', $student->id)
            ->with('quiz')
            ->latest()
            ->take(5)
            ->get();

        // Statistics
        $totalAttempts = QuizAttempt::where('user_id', $student->id)->count();
        $averageScore = QuizAttempt::where('user_id', $student->id)->avg('score') ??  0;
        $passedQuizzes = QuizAttempt::where('user_id', $student->id)->where('score', '>=', 50)->count();

        return view('student.dashboard', compact(
            'availableQuizzes',
            'recentAttempts',
            'totalAttempts',
            'averageScore',
            'passedQuizzes'
        ));
    }
}