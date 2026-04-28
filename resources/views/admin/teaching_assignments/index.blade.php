@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 1250px; margin-top: 2rem; margin-bottom: 2rem;">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Teaching Assignments & Load</h3>
        <a href="{{ route('admin.teaching-assignments.create') }}" class="btn btn-primary">Assign Teaching Load</a>
    </div>

    <h5 class="mb-2">Teacher Load Summary</h5>
    <div class="table-responsive mb-4">
        <table class="table table-sm table-bordered">
            <thead>
            <tr>
                <th>Teacher</th>
                <th>Total Assignments</th>
                <th>Active Load Hours</th>
            </tr>
            </thead>
            <tbody>
            @forelse($loadSummary as $teacher)
                <tr>
                    <td>{{ $teacher->name }}</td>
                    <td>{{ $teacher->teaching_assignments_count }}</td>
                    <td>{{ $teacher->total_load_hours ?? 0 }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No teacher load data found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <h5 class="mb-2">Assigned Responsibilities</h5>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Teacher</th>
                <th>Student</th>
                <th>Course / Subject</th>
                <th>Load (hrs)</th>
                <th>Status</th>
                <th>Assigned At</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($assignments as $assignment)
                <tr>
                    <td>{{ $assignment->teacher?->name }}</td>
                    <td>{{ $assignment->student?->name ?? '-' }}</td>
                    <td>{{ $assignment->course?->title ?? '-' }}</td>
                    <td>{{ $assignment->load_hours }}</td>
                    <td>{{ ucfirst($assignment->status) }}</td>
                    <td>{{ optional($assignment->assigned_at)->format('Y-m-d') }}</td>
                    <td>
                        <a href="{{ route('admin.teaching-assignments.edit', $assignment) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="{{ route('admin.teaching-assignments.destroy', $assignment) }}" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete assignment?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No assignments found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $assignments->links() }}
</div>
@stop
