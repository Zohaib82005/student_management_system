<div class="col-md-6">
    <label class="form-label">Course</label>
    <select name="course_id" class="form-select" required>
        <option value="">Select Course</option>
        @foreach($courses as $course)
            <option value="{{ $course->id }}" {{ (string) old('course_id', optional($schedule)->course_id) === (string) $course->id ? 'selected' : '' }}>{{ $course->course_code }} - {{ $course->title }}</option>
        @endforeach
    </select>
</div>

<div class="col-md-6">
    <label class="form-label">Teacher</label>
    <select name="teacher_id" class="form-select" required>
        <option value="">Select Teacher</option>
        @foreach($teachers as $teacher)
            <option value="{{ $teacher->id }}" {{ (string) old('teacher_id', optional($schedule)->teacher_id) === (string) $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>
        @endforeach
    </select>
</div>

<div class="col-md-3">
    <label class="form-label">Grade</label>
    <input type="text" name="grade" class="form-control" value="{{ old('grade', optional($schedule)->grade) }}" placeholder="e.g. Grade 7">
</div>

<div class="col-md-3">
    <label class="form-label">Section</label>
    <input type="text" name="section" class="form-control" value="{{ old('section', optional($schedule)->section) }}" placeholder="e.g. A">
</div>

<div class="col-md-3">
    <label class="form-label">Day</label>
    <select name="day_of_week" class="form-select" required>
        @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
            <option value="{{ $day }}" {{ old('day_of_week', optional($schedule)->day_of_week) === $day ? 'selected' : '' }}>{{ $day }}</option>
        @endforeach
    </select>
</div>

<div class="col-md-3">
    <label class="form-label">Room</label>
    <input type="text" name="room" class="form-control" value="{{ old('room', optional($schedule)->room) }}">
</div>

<div class="col-md-3">
    <label class="form-label">Start Time</label>
    <input type="time" name="start_time" class="form-control" value="{{ old('start_time', optional($schedule)->start_time ? substr($schedule->start_time, 0, 5) : '') }}" required>
</div>

<div class="col-md-3">
    <label class="form-label">End Time</label>
    <input type="time" name="end_time" class="form-control" value="{{ old('end_time', optional($schedule)->end_time ? substr($schedule->end_time, 0, 5) : '') }}" required>
</div>

<div class="col-md-3">
    <label class="form-label">Effective From</label>
    <input type="date" name="effective_from" class="form-control" value="{{ old('effective_from', optional(optional($schedule)->effective_from)->format('Y-m-d')) }}">
</div>

<div class="col-md-3">
    <label class="form-label">Effective To</label>
    <input type="date" name="effective_to" class="form-control" value="{{ old('effective_to', optional(optional($schedule)->effective_to)->format('Y-m-d')) }}">
</div>

<div class="col-md-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        <option value="active" {{ old('status', optional($schedule)->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
        <option value="inactive" {{ old('status', optional($schedule)->status ?? 'active') === 'inactive' ? 'selected' : '' }}>Inactive</option>
    </select>
</div>

<div class="col-12">
    <label class="form-label">Update Note</label>
    <textarea name="update_note" rows="3" class="form-control">{{ old('update_note', optional($schedule)->update_note) }}</textarea>
</div>

@if ($errors->any())
<div class="col-12">
    <div class="alert alert-danger">
        <ul style="margin-bottom:0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endif

<div class="col-12">
    <button type="submit" class="btn btn-primary">Save Schedule</button>
    <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">Cancel</a>
</div>
