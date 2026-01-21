<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAnswer;
use Illuminate\Http\Request;
use Carbon\Carbon;

class QuizController extends Controller
{
    
    public function start(Quiz $quiz)
    {
        $student = auth()->user();

        // Check if student belongs to this quiz's class
        if ($quiz->class_id !== $student->class_id) {
            return redirect()->route('student.dashboard')->with('error', 'This quiz is not for your class');
        }

        
        $alreadyAttempted = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $student->id)
            ->exists();

        if ($alreadyAttempted) {
            return redirect()->route('student.dashboard')->with('error', 'You have already taken this quiz');
        }

        
        if ($quiz->status !== 'active') {
            return redirect()->route('student.dashboard')->with('error', 'This quiz is not active');
        }

        $quiz->load('questions', 'class');

        return view('student.quiz.start', compact('quiz'));
    }

    

public function take(Quiz $quiz)
{
    
    $student = auth()->user();

   
    
    $quizClassId = $quiz->class_id;        
    $studentClassId = $student->class_id;  
    
    if ($quizClassId !== $studentClassId) {
        
        return redirect()->route('student.dashboard')
                        ->with('error', 'This quiz is not for your class.');
    }
    $alreadyTaken = QuizAttempt::where('quiz_id', $quiz->id) ->where('user_id', $student->id)->exists(); 

    if ($alreadyTaken == true) {
        
        return redirect()->route('student.dashboard')
                        ->with('error', 'You already took this quiz.');
    }

    
    $questions = $quiz->questions()->get();
    
    foreach ($questions as $question) {
        $allOptions = [
            $question->option_1,        
            $question->option_2,         
            $question->option_3,         
            $question->correct_answer   
        ];
        
    
        shuffle($allOptions);
        
       
        $question->shuffled_options = $allOptions;
    }
      $startTime = now();  
    
    $endTime = now()->addMinutes($quiz->duration);

    
    
    
    $quiz->load('class');

   
    
    
    return view('student.quiz.take', compact('quiz', 'questions', 'startTime', 'endTime'));
}
   
    public function submit(Request $request, Quiz $quiz)
    {
        $student = auth()->user();

      
        if ($quiz->class_id !== $student->class_id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $alreadyAttempted = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $student->id)
            ->exists();

        if ($alreadyAttempted) {
            return response()->json(['error' => 'Already attempted'], 400);
        }

        $validated = $request->validate([
            'answers' => 'required|array',
            'answers.*' => 'required|string',
        ]);

       
        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $student->id,
            'score' => 0, 
        ]);

        
        $correctCount = 0;
        $totalQuestions = $quiz->questions()->count();

        foreach ($validated['answers'] as $questionId => $answer) {
            $question = $quiz->questions()->find($questionId);
            
            if ($question) {
                $isCorrect = strtolower(trim($answer)) === strtolower(trim($question->correct_answer));
                
                if ($isCorrect) {
                    $correctCount++;
                }

                QuizAnswer::create([
                    'quiz_attempt_id' => $attempt->id,
                    'question_id' => $questionId,
                    'selected_answer' => $answer,
                    'is_correct' => $isCorrect,
                ]);
            }
        }

        
        $score = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100, 2) : 0;

        
        $attempt->update(['score' => $score]);

        return response()->json([
            'success' => true,
            'message' => 'Quiz submitted successfully',
            'redirect' => route('student.quiz.result', $attempt)
        ]);
    }

    
    public function result(QuizAttempt $attempt)
    {
        $student = auth()->user();

        
        if ($attempt->user_id !== $student->id) {
            return redirect()->route('student.dashboard')->with('error', 'Unauthorized access');
        }

        $attempt->load(['quiz.class', 'quiz.questions', 'answers.question']);

        return view('student.quiz.result', compact('attempt'));
    }
}