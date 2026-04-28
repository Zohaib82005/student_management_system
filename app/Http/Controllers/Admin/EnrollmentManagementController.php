<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnrollmentManagementController extends Controller
{
    public function index(): View
    {
        $enrollments = Enrollment::with(['student', 'course'])->latest()->paginate(20);

        return view('admin.enrollments.index', compact('enrollments'));
    }

    public function create(): View
    {
        $students = Student::orderBy('name')->get();
        $courses = Course::orderBy('title')->get();

        return view('admin.enrollments.create', compact('students', 'courses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'course_id' => ['required', 'exists:courses,id'],
            'enrolled_at' => ['nullable', 'date'],
            'status' => ['required', 'in:pending,approved,rejected,withdrawn'],
            'admission_history' => ['nullable', 'string'],
        ]);

        $validated['admission_history'] = $this->buildHistoryEntry(
            oldStatus: null,
            newStatus: $validated['status'],
            note: $validated['admission_history'] ?? 'Enrollment created'
        );

        Enrollment::create($validated);

        return redirect()->route('admin.enrollments.index')->with('success', 'Enrollment created successfully.');
    }

    public function edit(Enrollment $enrollment): View
    {
        $students = Student::orderBy('name')->get();
        $courses = Course::orderBy('title')->get();

        return view('admin.enrollments.edit', compact('enrollment', 'students', 'courses'));
    }

    public function update(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'course_id' => ['required', 'exists:courses,id'],
            'enrolled_at' => ['nullable', 'date'],
            'status' => ['required', 'in:pending,approved,rejected,withdrawn'],
            'admission_note' => ['nullable', 'string'],
        ]);

        $history = $enrollment->admission_history;

        if ($enrollment->status !== $validated['status'] || ! empty($validated['admission_note'])) {
            $history .= PHP_EOL . $this->buildHistoryEntry(
                oldStatus: $enrollment->status,
                newStatus: $validated['status'],
                note: $validated['admission_note'] ?: 'Status updated'
            );
        }

        $enrollment->update([
            'student_id' => $validated['student_id'],
            'course_id' => $validated['course_id'],
            'enrolled_at' => $validated['enrolled_at'] ?? $enrollment->enrolled_at,
            'status' => $validated['status'],
            'admission_history' => trim((string) $history),
        ]);

        return redirect()->route('admin.enrollments.index')->with('success', 'Enrollment updated successfully.');
    }

    public function destroy(Enrollment $enrollment): RedirectResponse
    {
        $enrollment->delete();

        return redirect()->route('admin.enrollments.index')->with('success', 'Enrollment deleted successfully.');
    }

    private function buildHistoryEntry(?string $oldStatus, string $newStatus, string $note): string
    {
        $timestamp = Carbon::now()->format('Y-m-d H:i:s');
        $transition = $oldStatus ? "{$oldStatus} -> {$newStatus}" : "created -> {$newStatus}";

        return "[{$timestamp}] {$transition}: {$note}";
    }
}
