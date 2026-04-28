<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Department;
use App\Models\FeeStructure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeeStructureController extends Controller
{
    public function index(): View
    {
        $structures = FeeStructure::with(['department', 'course'])->latest()->paginate(15);

        return view('admin.fees.structures.index', compact('structures'));
    }

    public function create(): View
    {
        $departments = Department::where('status', true)->orderBy('name')->get();
        $courses = Course::where('status', true)->orderBy('title')->get();

        return view('admin.fees.structures.create', compact('departments', 'courses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'department_id' => ['nullable', 'exists:departments,id'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'fee_code' => ['required', 'string', 'max:60', 'unique:fee_structures,fee_code'],
            'amount' => ['required', 'numeric', 'min:0'],
            'due_date' => ['nullable', 'date'],
            'frequency' => ['required', 'in:one-time,monthly,quarterly,yearly'],
            'status' => ['required', 'boolean'],
            'description' => ['nullable', 'string'],
        ]);

        FeeStructure::create($validated);

        return redirect()->route('admin.fee-structures.index')->with('success', 'Fee structure created successfully.');
    }

    public function edit(FeeStructure $fee_structure): View
    {
        $departments = Department::where('status', true)->orderBy('name')->get();
        $courses = Course::where('status', true)->orderBy('title')->get();

        return view('admin.fees.structures.edit', [
            'structure' => $fee_structure,
            'departments' => $departments,
            'courses' => $courses,
        ]);
    }

    public function update(Request $request, FeeStructure $fee_structure): RedirectResponse
    {
        $validated = $request->validate([
            'department_id' => ['nullable', 'exists:departments,id'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'fee_code' => ['required', 'string', 'max:60', 'unique:fee_structures,fee_code,' . $fee_structure->id],
            'amount' => ['required', 'numeric', 'min:0'],
            'due_date' => ['nullable', 'date'],
            'frequency' => ['required', 'in:one-time,monthly,quarterly,yearly'],
            'status' => ['required', 'boolean'],
            'description' => ['nullable', 'string'],
        ]);

        $fee_structure->update($validated);

        return redirect()->route('admin.fee-structures.index')->with('success', 'Fee structure updated successfully.');
    }

    public function destroy(FeeStructure $fee_structure): RedirectResponse
    {
        $fee_structure->delete();

        return redirect()->route('admin.fee-structures.index')->with('success', 'Fee structure deleted successfully.');
    }
}
