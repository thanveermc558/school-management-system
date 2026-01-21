<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\ClassModel;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index()
    {
      //  die('sds');
        $quizzes = Quiz::with('class')->latest()->paginate(15);
        $classes = ClassModel::all();
        return view('admin.quizzes.index', compact('quizzes', 'classes'));
    }

    

    public function store(Request $request)
    {
        $validated = $request->validate([
            'quiz_name' => 'required|string|max:255',
            'quiz_date' => 'required|date',
            'duration' => 'required|integer|min:1',
            'class_id' => 'required|exists:classes,id',
            'status' => 'required',
        ]);

        $quiz = Quiz::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'quiz' => $quiz->load('class')
            ]);
        }

        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz created successfully');
    }

    public function show(Quiz $quiz)
    {
        $quiz->load('questions', 'class');
        return view('admin.quizzes.show', compact('quiz'));
    }

    

    public function update(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'quiz_name' => 'required|string|max:255',
            'quiz_date' => 'required|date',
            'duration' => 'required|integer|min:1',
            'class_id' => 'required|exists:classes,id',
            'status' => 'required',
        ]);

        $quiz->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'quiz' => $quiz->load('class')
            ]);
        }

        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz updated successfully');
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz deleted successfully');
    }
}