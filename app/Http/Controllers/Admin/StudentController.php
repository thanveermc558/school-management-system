<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        $students = User::with(['role', 'class'])
            ->whereHas('role', fn($q) => $q->where('name', 'student'))
            ->latest()
            ->paginate(15);

        $classes = ClassModel::all();

        return view('admin.students.index', compact('students', 'classes'));
    }

    public function create()
    {
        $classes = ClassModel::all();
        return view('admin.students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        
        $validated = $request->validate([
            'student_id' => 'required|unique:users,student_id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'class_id' => 'required|exists:classes,id',
            'status' => 'required',
        ]);

        $studentRole = Role::where('name', 'student')->first();

        $student = User::create([
            'student_id' => $validated['student_id'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'class_id' => $validated['class_id'],
            'role_id' => $studentRole->id,
            'status' => $validated['status'],
        ]);

        // Return JSON for AJAX request
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Student created successfully',
                'student' => $student->load('class')
            ]);
        }

        return redirect()->route('admin.students.index')->with('success', 'Student created successfully');
    }

    public function edit(User $student)
    {
        $classes = ClassModel::all();
        return view('admin.students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, User $student)
    {
        $validated = $request->validate([
            'student_id' => 'required|unique:users,student_id,' .  $student->id,
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' .  $student->id,
            'class_id' => 'required|exists:classes,id',
            'status' => 'required',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        $student->update($validated);

        
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Student updated successfully',
                'student' => $student->load('class')
            ]);
        }

        return redirect()->route('admin.students.index')->with('success', 'Student updated successfully');
    }

    public function destroy(User $student)
    {
        $student->delete();

        // Return JSON for AJAX request
        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Student deleted successfully'
            ]);
        }

        return redirect()->route('admin.students.index')->with('success', 'Student deleted successfully');
    }
}