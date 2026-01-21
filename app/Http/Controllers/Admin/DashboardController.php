<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Quiz;
use App\Models\QuizAttempt;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_students' => User::whereHas('role', fn($q) => $q->where('name', 'student'))->count(),
            'total_quizzes' => Quiz::count(),
            'total_attempts' => QuizAttempt::count(),
            'active_quizzes' => Quiz:: where('status', 'active')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}