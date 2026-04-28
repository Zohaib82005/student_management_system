@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 1200px; margin-top: 2rem; margin-bottom: 2rem;">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Courses</h3>
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">Add Course</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Department</th>
                <th>Code</th>
                <th>Title</th>
                <th>Credit Hours</th>
                <th>Level</th>
                <th>Status</th>
                <th>Dates</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->department?->name ?? '-' }}</td>
                    <td>{{ $course->course_code }}</td>
                    <td>{{ $course->title }}</td>
                    <td>{{ $course->credit_hours }}</td>
                    <td>{{ $course->academic_level }}</td>
                    <td>{{ $course->status ? 'Active' : 'Inactive' }}</td>
                    <td>{{ optional($course->start_date)->format('Y-m-d') }} to {{ optional($course->end_date)->format('Y-m-d') }}</td>
                    <td>
                        <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this course?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No courses found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $courses->links() }}
</div>
@stop
