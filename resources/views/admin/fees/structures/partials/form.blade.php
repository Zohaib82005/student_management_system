<div class="col-md-6">
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', optional($structure)->title) }}" required>
</div>

<div class="col-md-3">
    <label class="form-label">Fee Code</label>
    <input type="text" name="fee_code" class="form-control" value="{{ old('fee_code', optional($structure)->fee_code) }}" required>
</div>

<div class="col-md-3">
    <label class="form-label">Amount</label>
    <input type="number" step="0.01" min="0" name="amount" class="form-control" value="{{ old('amount', optional($structure)->amount) }}" required>
</div>

<div class="col-md-4">
    <label class="form-label">Department</label>
    <select name="department_id" class="form-select">
        <option value="">Select Department</option>
        @foreach($departments as $department)
            <option value="{{ $department->id }}" {{ (string) old('department_id', optional($structure)->department_id) === (string) $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
        @endforeach
    </select>
</div>

<div class="col-md-4">
    <label class="form-label">Course</label>
    <select name="course_id" class="form-select">
        <option value="">Select Course</option>
        @foreach($courses as $course)
            <option value="{{ $course->id }}" {{ (string) old('course_id', optional($structure)->course_id) === (string) $course->id ? 'selected' : '' }}>{{ $course->course_code }} - {{ $course->title }}</option>
        @endforeach
    </select>
</div>

<div class="col-md-4">
    <label class="form-label">Frequency</label>
    <select name="frequency" class="form-select" required>
        @foreach(['one-time' => 'One Time', 'monthly' => 'Monthly', 'quarterly' => 'Quarterly', 'yearly' => 'Yearly'] as $value => $label)
            <option value="{{ $value }}" {{ old('frequency', optional($structure)->frequency ?? 'one-time') === $value ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
</div>

<div class="col-md-4">
    <label class="form-label">Due Date</label>
    <input type="date" name="due_date" class="form-control" value="{{ old('due_date', optional(optional($structure)->due_date)->format('Y-m-d')) }}">
</div>

<div class="col-md-4">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        <option value="1" {{ (string) old('status', optional($structure)->status ?? 1) === '1' ? 'selected' : '' }}>Active</option>
        <option value="0" {{ (string) old('status', optional($structure)->status ?? 1) === '0' ? 'selected' : '' }}>Inactive</option>
    </select>
</div>

<div class="col-12">
    <label class="form-label">Description</label>
    <textarea name="description" rows="3" class="form-control">{{ old('description', optional($structure)->description) }}</textarea>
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
    <button class="btn btn-primary" type="submit">Save Fee Structure</button>
    <a href="{{ route('admin.fee-structures.index') }}" class="btn btn-secondary">Cancel</a>
</div>
