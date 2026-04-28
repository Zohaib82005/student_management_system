@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 1200px; margin-top: 2rem; margin-bottom: 2rem;">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Enrollments</h3>
        <a href="{{ route('admin.enrollments.create') }}" class="btn btn-primary">Add Enrollment</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Student</th>
                <th>Course</th>
                <th>Status</th>
                <th>Enrolled At</th>
                <th>Admission History</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($enrollments as $enrollment)
                <tr>
                    <td>{{ $enrollment->student?->name }}</td>
                    <td>{{ $enrollment->course?->title }}</td>
                    <td>{{ ucfirst($enrollment->status) }}</td>
                    <td>{{ optional($enrollment->enrolled_at)->format('Y-m-d') }}</td>
                    <td style="max-width: 350px; white-space: pre-wrap;">{{ $enrollment->admission_history }}</td>
                    <td>
                        <a href="{{ route('admin.enrollments.edit', $enrollment) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="{{ route('admin.enrollments.destroy', $enrollment) }}" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this enrollment?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No enrollments found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $enrollments->links() }}
</div>
@stop
