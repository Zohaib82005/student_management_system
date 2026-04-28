<div class="col-md-6">
    <label class="form-label">Teacher</label>
    <select name="teacher_id" class="form-select" required>
        <option value="">Select teacher</option>
        @foreach($teachers as $teacher)
            <option value="{{ $teacher->id }}" {{ (string) old('teacher_id', optional($assignment)->teacher_id) === (string) $teacher->id ? 'selected' : '' }}>
                {{ $teacher->name }} ({{ $teacher->employee_id }})
            </option>
        @endforeach
    </select>
</div>

<div class="col-md-6">
    <label class="form-label">Student (Optional)</label>
    <select name="student_id" class="form-select">
        <option value="">No specific student</option>
        @foreach($students as $student)
            <option value="{{ $student->id }}" {{ (string) old('student_id', optional($assignment)->student_id) === (string) $student->id ? 'selected' : '' }}>
                {{ $student->name }} ({{ $student->admission_number }})
            </option>
        @endforeach
    </select>
</div>

<div class="col-md-6">
    <label class="form-label">Course / Subject</label>
    <select name="course_id" class="form-select" required>
        <option value="">Select course</option>
        @foreach($courses as $course)
            <option value="{{ $course->id }}" {{ (string) old('course_id', optional($assignment)->course_id) === (string) $course->id ? 'selected' : '' }}>
                {{ $course->course_code }} - {{ $course->title }}
            </option>
        @endforeach
    </select>
</div>

<div class="col-md-4">
    <label class="form-label">Teaching Load Hours</label>
    <input type="number" min="1" max="80" name="load_hours" class="form-control" value="{{ old('load_hours', optional($assignment)->load_hours ?? 1) }}" required>
</div>

<div class="col-md-4">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        <option value="assigned" {{ old('status', optional($assignment)->status) === 'assigned' ? 'selected' : '' }}>Assigned</option>
        <option value="in-progress" {{ old('status', optional($assignment)->status) === 'in-progress' ? 'selected' : '' }}>In Progress</option>
        <option value="completed" {{ old('status', optional($assignment)->status) === 'completed' ? 'selected' : '' }}>Completed</option>
        <option value="on-hold" {{ old('status', optional($assignment)->status) === 'on-hold' ? 'selected' : '' }}>On Hold</option>
    </select>
</div>

<div class="col-md-4">
    <label class="form-label">Assigned Date</label>
    <input type="date" name="assigned_at" class="form-control" value="{{ old('assigned_at', optional(optional($assignment)->assigned_at)->format('Y-m-d')) }}">
</div>

<div class="col-12">
    <label class="form-label">Responsibility Notes</label>
    <textarea name="responsibility_note" rows="4" class="form-control">{{ old('responsibility_note', optional($assignment)->responsibility_note) }}</textarea>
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
    <button type="submit" class="btn btn-primary">Save Assignment</button>
    <a href="{{ route('admin.teaching-assignments.index') }}" class="btn btn-secondary">Cancel</a>
</div>
