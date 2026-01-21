<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    
     
    
    public function store(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'question' => 'required|string|min:5',
            'option_1' => 'required|string|min: 1',
            'option_2' => 'required|string|min: 1',
            'option_3' => 'required|string|min:1',
            'correct_answer' => 'required|string|min:1',
        ]);

        $validated['quiz_id'] = $quiz->id;
        $validated['order'] = $quiz->questions()->count() + 1;

        $question = Question::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Question added successfully',
                'question' => $question
            ]);
        }

        return redirect()->route('admin.quizzes.show', $quiz)->with('success', 'Question added successfully');
    }

    
     // Update an existing question
     
    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'question' => 'required|string|min:5',
            'option_1' => 'required|string|min: 1',
            'option_2' => 'required|string|min:1',
            'option_3' => 'required|string|min:1',
            'correct_answer' => 'required|string|min:1',
        ]);

        $question->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Question updated successfully',
                'question' => $question
            ]);
        }

        return redirect()->route('admin.quizzes.show', $question->quiz)->with('success', 'Question updated successfully');
    }

    
    public function destroy(Question $question)
    {
        $quizId = $question->quiz_id;
        $question->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Question deleted successfully'
            ]);
        }

        return redirect()->route('admin.quizzes.show', $quizId)->with('success', 'Question deleted successfully');
    }
}