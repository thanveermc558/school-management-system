<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Student\AuthController as StudentAuthController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\QuizController as StudentQuizController;



// Admin Authentication
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController:: class, 'login']);
    });

    Route::post('/logout', [AdminAuthController:: class, 'logout'])->name('logout');
});

// Admin Panel
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Student Management
    Route::resource('students', StudentController::class);
    
    // Quiz Management
  //  Route::resource('quizzes', QuizController::class);
  Route::get('/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
Route::post('/quizzes', [QuizController::class, 'store'])->name('quizzes.store');
Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
Route::put('/quizzes/{quiz}', [QuizController::class, 'update'])->name('quizzes.update');
Route::delete('/quizzes/{quiz}', [QuizController::class, 'destroy'])->name('quizzes.destroy');
    
    // Question Management
    Route::get('/quizzes/{quiz}/questions/create', [QuestionController::class, 'create'])->name('questions.create');
    Route::post('/quizzes/{quiz}/questions', [QuestionController::class, 'store'])->name('questions.store');
    Route::get('/questions/{question}/edit', [QuestionController::class, 'edit'])->name('questions.edit');
    Route::put('/questions/{question}', [QuestionController::class, 'update'])->name('questions.update');
    Route::delete('/questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');
    
    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/quiz', [ReportController::class, 'quizReport'])->name('reports.quiz');
    Route::get('/reports/quiz/{quiz}/participation', [ReportController::class, 'studentParticipation'])->name('reports.participation');
    Route::get('/reports/classwise', [ReportController:: class, 'classWiseReport'])->name('reports.classwise');
});



// Student Authentication
Route::prefix('student')->name('student.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [StudentAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [StudentAuthController::class, 'login']);
    });

    Route::post('/logout', [StudentAuthController::class, 'logout'])->name('logout');
});

// Student Panel
Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    
    // Quiz
    Route::get('/quiz/{quiz}/start', [StudentQuizController:: class, 'start'])->name('quiz.start');
    Route::get('/quiz/attempt/{attempt}/question/{question}', [StudentQuizController::class, 'take'])->name('quiz.take');
    Route::post('/quiz/attempt/{attempt}/answer', [StudentQuizController::class, 'saveAnswer'])->name('quiz.answer');
    Route::post('/quiz/attempt/{attempt}/submit', [StudentQuizController::class, 'submit'])->name('quiz.submit');
    Route::get('/quiz/attempt/{attempt}/result', [StudentQuizController::class, 'result'])->name('quiz.result');
});