<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassSchedule;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassScheduleController extends Controller
{
    public function index(): View
    {
        $schedules = ClassSchedule::with(['course.department', 'teacher'])
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->paginate(20);

        return view('admin.schedules.index', compact('schedules'));
    }

    public function create(): View
    {
        $courses = Course::where('status', true)->orderBy('title')->get();
        $teachers = Teacher::where('status', true)->orderBy('name')->get();

        return view('admin.schedules.create', compact('courses', 'teachers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSchedule($request);

        $conflictMessage = $this->findConflictMessage($validated);
        if ($conflictMessage) {
            return back()->withInput()->withErrors(['start_time' => $conflictMessage]);
        }

        ClassSchedule::create($validated);

        return redirect()->route('admin.schedules.index')->with('success', 'Schedule created successfully.');
    }

    public function edit(ClassSchedule $schedule): View
    {
        $courses = Course::where('status', true)->orderBy('title')->get();
        $teachers = Teacher::where('status', true)->orderBy('name')->get();

        return view('admin.schedules.edit', compact('schedule', 'courses', 'teachers'));
    }

    public function update(Request $request, ClassSchedule $schedule): RedirectResponse
    {
        $validated = $this->validateSchedule($request);

        $conflictMessage = $this->findConflictMessage($validated, $schedule->id);
        if ($conflictMessage) {
            return back()->withInput()->withErrors(['start_time' => $conflictMessage]);
        }

        $schedule->update($validated);

        return redirect()->route('admin.schedules.index')->with('success', 'Schedule updated in real-time successfully.');
    }

    public function destroy(ClassSchedule $schedule): RedirectResponse
    {
        $schedule->delete();

        return redirect()->route('admin.schedules.index')->with('success', 'Schedule deleted successfully.');
    }

    private function validateSchedule(Request $request): array
    {
        return $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'teacher_id' => ['required', 'exists:teachers,id'],
            'grade' => ['nullable', 'string', 'max:50'],
            'section' => ['nullable', 'string', 'max:50'],
            'day_of_week' => ['required', 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:active,inactive'],
            'effective_from' => ['nullable', 'date'],
            'effective_to' => ['nullable', 'date', 'after_or_equal:effective_from'],
            'update_note' => ['nullable', 'string'],
        ]);
    }

    private function findConflictMessage(array $data, ?int $ignoreId = null): ?string
    {
        $baseQuery = ClassSchedule::query()
            ->where('day_of_week', $data['day_of_week'])
            ->where('status', 'active')
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time']);

        if ($ignoreId) {
            $baseQuery->where('id', '!=', $ignoreId);
        }

        $teacherConflict = (clone $baseQuery)
            ->where('teacher_id', $data['teacher_id'])
            ->exists();

        if ($teacherConflict) {
            return 'Teacher conflict detected: this teacher already has a class in this time slot.';
        }

        if (! empty($data['grade']) && ! empty($data['section'])) {
            $studentConflict = (clone $baseQuery)
                ->where('grade', $data['grade'])
                ->where('section', $data['section'])
                ->exists();

            if ($studentConflict) {
                return 'Student timetable conflict detected for the selected grade/section.';
            }
        }

        return null;
    }
}
