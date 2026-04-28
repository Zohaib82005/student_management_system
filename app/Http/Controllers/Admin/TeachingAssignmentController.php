<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\TeachingAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeachingAssignmentController extends Controller
{
    public function index(): View
    {
        $assignments = TeachingAssignment::with(['teacher', 'student', 'course'])
            ->latest()
            ->paginate(20);

        $loadSummary = Teacher::query()
            ->withSum(['teachingAssignments as total_load_hours' => function ($query) {
                $query->whereIn('status', ['assigned', 'in-progress']);
            }], 'load_hours')
            ->withCount('teachingAssignments')
            ->orderBy('name')
            ->get();

        return view('admin.teaching_assignments.index', compact('assignments', 'loadSummary'));
    }

    public function create(): View
    {
        $teachers = Teacher::where('status', true)->orderBy('name')->get();
        $students = Student::where('status', true)->orderBy('name')->get();
        $courses = Course::where('status', true)->orderBy('title')->get();

        return view('admin.teaching_assignments.create', compact('teachers', 'students', 'courses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'teacher_id' => ['required', 'exists:teachers,id'],
            'student_id' => ['nullable', 'exists:students,id'],
            'course_id' => ['required', 'exists:courses,id'],
            'load_hours' => ['required', 'integer', 'min:1', 'max:80'],
            'status' => ['required', 'in:assigned,in-progress,completed,on-hold'],
            'assigned_at' => ['nullable', 'date'],
            'responsibility_note' => ['nullable', 'string'],
        ]);

        TeachingAssignment::create($validated);

        return redirect()->route('admin.teaching-assignments.index')->with('success', 'Teaching assignment created successfully.');
    }

    public function edit(TeachingAssignment $teaching_assignment): View
    {
        $teachers = Teacher::where('status', true)->orderBy('name')->get();
        $students = Student::where('status', true)->orderBy('name')->get();
        $courses = Course::where('status', true)->orderBy('title')->get();

        return view('admin.teaching_assignments.edit', [
            'assignment' => $teaching_assignment,
            'teachers' => $teachers,
            'students' => $students,
            'courses' => $courses,
        ]);
    }

    public function update(Request $request, TeachingAssignment $teaching_assignment): RedirectResponse
    {
        $validated = $request->validate([
            'teacher_id' => ['required', 'exists:teachers,id'],
            'student_id' => ['nullable', 'exists:students,id'],
            'course_id' => ['required', 'exists:courses,id'],
            'load_hours' => ['required', 'integer', 'min:1', 'max:80'],
            'status' => ['required', 'in:assigned,in-progress,completed,on-hold'],
            'assigned_at' => ['nullable', 'date'],
            'responsibility_note' => ['nullable', 'string'],
        ]);

        $teaching_assignment->update($validated);

        return redirect()->route('admin.teaching-assignments.index')->with('success', 'Teaching assignment updated successfully.');
    }

    public function destroy(TeachingAssignment $teaching_assignment): RedirectResponse
    {
        $teaching_assignment->delete();

        return redirect()->route('admin.teaching-assignments.index')->with('success', 'Teaching assignment deleted successfully.');
    }
}
