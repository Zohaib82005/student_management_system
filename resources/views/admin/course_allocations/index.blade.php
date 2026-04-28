@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 1250px; margin-top: 2rem; margin-bottom: 2rem;">
    <h3 class="mb-3">Course Allocation Module</h3>

    <div class="mb-4">
        <a href="{{ route('admin.enrollments.create') }}" class="btn btn-primary btn-sm">Allocate Course to Student</a>
        <a href="{{ route('admin.teaching-assignments.create') }}" class="btn btn-primary btn-sm">Allocate Course to Teacher</a>
        <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary btn-sm">Manage Courses</a>
        <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-secondary btn-sm">Manage Departments</a>
    </div>

    <h5>Student Course Allocations</h5>
    <div class="table-responsive mb-4">
        <table class="table table-bordered table-sm">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Enrolled At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($studentAllocations as $allocation)
                    <tr>
                        <td>{{ $allocation->student?->name }}</td>
                        <td>{{ $allocation->course?->title }}</td>
                        <td>{{ $allocation->course?->department?->name ?? '-' }}</td>
                        <td>{{ ucfirst($allocation->status) }}</td>
                        <td>{{ optional($allocation->enrolled_at)->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">No student allocations found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $studentAllocations->links() }}

    <h5 class="mt-4">Teacher Course Responsibilities</h5>
    <div class="table-responsive mb-2">
        <table class="table table-bordered table-sm">
            <thead>
                <tr>
                    <th>Teacher</th>
                    <th>Course</th>
                    <th>Department</th>
                    <th>Student (Optional)</th>
                    <th>Load Hours</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teacherAllocations as $allocation)
                    <tr>
                        <td>{{ $allocation->teacher?->name }}</td>
                        <td>{{ $allocation->course?->title }}</td>
                        <td>{{ $allocation->course?->department?->name ?? '-' }}</td>
                        <td>{{ $allocation->student?->name ?? '-' }}</td>
                        <td>{{ $allocation->load_hours }}</td>
                        <td>{{ ucfirst($allocation->status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">No teacher allocations found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $teacherAllocations->links() }}
</div>
@stop
