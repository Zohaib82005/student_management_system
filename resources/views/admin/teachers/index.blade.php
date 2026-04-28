@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 1100px; margin-top: 2rem; margin-bottom: 2rem;">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Teachers</h3>
        <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary">Register Teacher</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Employee ID</th>
                <th>Specialization</th>
                <th>Active Assignments</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($teachers as $teacher)
                <tr>
                    <td>{{ $teacher->name }}</td>
                    <td>{{ $teacher->email }}</td>
                    <td>{{ $teacher->employee_id }}</td>
                    <td>{{ $teacher->specialization }}</td>
                    <td>{{ $teacher->teaching_assignments_count }}</td>
                    <td>{{ $teacher->status ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <a href="{{ route('admin.teachers.edit', $teacher) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this teacher?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No teachers found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $teachers->links() }}
</div>
@stop
