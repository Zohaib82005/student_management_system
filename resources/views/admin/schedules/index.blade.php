@extends('layouts/layout')

@section('scripts')
<script>
    setTimeout(function () {
        window.location.reload();
    }, 60000);
</script>
@stop

@section('content')
<div class="container" style="max-width: 1250px; margin-top: 2rem; margin-bottom: 2rem;">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Class Time Schedules</h3>
        <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary">Create Schedule</a>
    </div>

    <p class="text-muted">This page auto-refreshes every 60 seconds to reflect time changes in near real-time.</p>

    <table class="table table-bordered table-sm">
        <thead>
            <tr>
                <th>Day</th>
                <th>Time</th>
                <th>Course</th>
                <th>Teacher</th>
                <th>Grade/Section</th>
                <th>Room</th>
                <th>Status</th>
                <th>Updated</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($schedules as $schedule)
                <tr>
                    <td>{{ $schedule->day_of_week }}</td>
                    <td>{{ \Illuminate\Support\Str::of((string) $schedule->start_time)->substr(0, 5) }} - {{ \Illuminate\Support\Str::of((string) $schedule->end_time)->substr(0, 5) }}</td>
                    <td>{{ $schedule->course?->title }}</td>
                    <td>{{ $schedule->teacher?->name }}</td>
                    <td>{{ ($schedule->grade ?? '-') . ' / ' . ($schedule->section ?? '-') }}</td>
                    <td>{{ $schedule->room ?? '-' }}</td>
                    <td>{{ ucfirst($schedule->status) }}</td>
                    <td>{{ $schedule->updated_at?->format('Y-m-d H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.schedules.edit', $schedule) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.schedules.destroy', $schedule) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete schedule?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9">No schedules found.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $schedules->links() }}
</div>
@stop
