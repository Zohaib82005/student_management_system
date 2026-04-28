@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 1200px; margin-top: 2rem; margin-bottom: 2rem;">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Fee Structures</h3>
        <a href="{{ route('admin.fee-structures.create') }}" class="btn btn-primary">Add Fee Structure</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Code</th>
                <th>Department</th>
                <th>Course</th>
                <th>Amount</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($structures as $structure)
                <tr>
                    <td>{{ $structure->title }}</td>
                    <td>{{ $structure->fee_code }}</td>
                    <td>{{ $structure->department?->name ?? '-' }}</td>
                    <td>{{ $structure->course?->title ?? '-' }}</td>
                    <td>{{ number_format($structure->amount, 2) }}</td>
                    <td>{{ optional($structure->due_date)->format('Y-m-d') }}</td>
                    <td>{{ $structure->status ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <a href="{{ route('admin.fee-structures.edit', $structure) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="{{ route('admin.fee-structures.destroy', $structure) }}" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this structure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">No fee structures found.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $structures->links() }}
</div>
@stop
