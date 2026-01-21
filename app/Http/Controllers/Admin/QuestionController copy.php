<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function create(Quiz $quiz)
    {
        return view('admin.questions.create', compact('quiz'));
    }

    public function store(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'option_1' => 'required|string',
            'option_2' => 'required|string',
            'option_3' => 'required|string',
            'correct_answer' => 'required|string',
        ]);

        $validated['quiz_id'] = $quiz->id;
        $validated['order'] = $quiz->questions()->count() + 1;

        $question = Question::create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Question added successfully',
                'question' => $question
            ]);
        }

        return redirect()->route('admin.quizzes.show', $quiz)->with('success', 'Question added successfully');
    }

    public function edit(Question $question)
    {
        return view('admin.questions.edit', compact('question'));
    }

    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'option_1' => 'required|string',
            'option_2' => 'required|string',
            'option_3' => 'required|string',
            'correct_answer' => 'required|string',
        ]);

        $question->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Question updated successfully'
            ]);
        }
  //die('here123');
        return redirect()->route('admin.quizzes.show', $question->quiz)->with('success', 'Question updated successfully');
    }

    public function destroy(Question $question)
    {
        $quizId = $question->quiz_id;
        $question->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Question deleted successfully']);
        }

        return redirect()->route('admin.quizzes.show', $quizId)->with('success', 'Question deleted successfully');
    }
}