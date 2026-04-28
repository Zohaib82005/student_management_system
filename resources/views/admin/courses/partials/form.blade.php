<div class="col-md-4">
    <label class="form-label">Department</label>
    <select name="department_id" class="form-select">
        <option value="">Select Department</option>
        @foreach(($departments ?? collect()) as $department)
            <option value="{{ $department->id }}" {{ (string) old('department_id', optional($course)->department_id) === (string) $department->id ? 'selected' : '' }}>
                {{ $department->name }} ({{ $department->code }})
            </option>
        @endforeach
    </select>
</div>

<div class="col-md-4">
    <label class="form-label">Course Code</label>
    <input type="text" name="course_code" class="form-control" value="{{ old('course_code', optional($course)->course_code) }}" required>
</div>

<div class="col-md-4">
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', optional($course)->title) }}" required>
</div>

<div class="col-12">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="4">{{ old('description', optional($course)->description) }}</textarea>
</div>

<div class="col-md-3">
    <label class="form-label">Credit Hours</label>
    <input type="number" min="1" max="20" name="credit_hours" class="form-control" value="{{ old('credit_hours', optional($course)->credit_hours ?? 1) }}" required>
</div>

<div class="col-md-3">
    <label class="form-label">Academic Level</label>
    <input type="text" name="academic_level" class="form-control" value="{{ old('academic_level', optional($course)->academic_level) }}">
</div>

<div class="col-md-3">
    <label class="form-label">Start Date</label>
    <input type="date" name="start_date" class="form-control" value="{{ old('start_date', optional(optional($course)->start_date)->format('Y-m-d')) }}">
</div>

<div class="col-md-3">
    <label class="form-label">End Date</label>
    <input type="date" name="end_date" class="form-control" value="{{ old('end_date', optional(optional($course)->end_date)->format('Y-m-d')) }}">
</div>

<div class="col-md-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        <option value="1" {{ (string) old('status', optional($course)->status ?? 1) === '1' ? 'selected' : '' }}>Active</option>
        <option value="0" {{ (string) old('status', optional($course)->status ?? 1) === '0' ? 'selected' : '' }}>Inactive</option>
    </select>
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
    <button type="submit" class="btn btn-primary">Save Course</button>
    <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">Cancel</a>
</div>
