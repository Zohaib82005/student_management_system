@extends('layouts/layout')

@section('styles')
<style>
    .admin-wrap { max-width: 1200px; margin: 2rem auto; }
    .admin-actions { display: flex; justify-content: space-between; margin-bottom: 1rem; }
    .admin-table { width: 100%; border-collapse: collapse; background: #fff; }
    .admin-table th, .admin-table td { border: 1px solid #ddd; padding: 10px; }
    .admin-table th { background: #f3f4f6; }
    .btn { padding: 6px 10px; border-radius: 6px; text-decoration: none; border: none; cursor: pointer; }
    .btn-primary { background: #2563eb; color: #fff; }
    .btn-warning { background: #f59e0b; color: #fff; }
    .btn-danger { background: #dc2626; color: #fff; }
</style>
@stop

@section('content')
<div class="admin-wrap">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="admin-actions">
        <h3>Student Profiles</h3>
        <a class="btn btn-primary" href="{{ route('admin.students.create') }}">Add Student</a>
    </div>

    <table class="admin-table">
        <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Admission #</th>
            <th>Grade</th>
            <th>Admission Status</th>
            <th>Active</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse($students as $student)
            <tr>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->admission_number }}</td>
                <td>{{ $student->grade }}</td>
                <td>{{ ucfirst($student->admission_status) }}</td>
                <td>{{ $student->status ? 'Yes' : 'No' }}</td>
                <td>
                    <a class="btn btn-warning" href="{{ route('admin.students.edit', $student) }}">Edit</a>
                    <form action="{{ route('admin.students.destroy', $student) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" onclick="return confirm('Delete this student?')" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No students found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div style="margin-top: 12px;">
        {{ $students->links() }}
    </div>
</div>
@stop
