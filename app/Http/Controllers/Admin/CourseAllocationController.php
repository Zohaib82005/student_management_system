<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\TeachingAssignment;
use Illuminate\View\View;

class CourseAllocationController extends Controller
{
    public function index(): View
    {
        $studentAllocations = Enrollment::with(['student', 'course.department'])
            ->latest()
            ->paginate(10, ['*'], 'student_page');

        $teacherAllocations = TeachingAssignment::with(['teacher', 'student', 'course.department'])
            ->latest()
            ->paginate(10, ['*'], 'teacher_page');

        return view('admin.course_allocations.index', compact('studentAllocations', 'teacherAllocations'));
    }
}
