<div class="col-md-6">
    <label class="form-label">Student</label>
    <select name="student_id" class="form-select" required>
        <option value="">Select student</option>
        @foreach($students as $student)
            <option value="{{ $student->id }}" {{ (string) old('student_id', optional($enrollment)->student_id) === (string) $student->id ? 'selected' : '' }}>
                {{ $student->name }} ({{ $student->admission_number }})
            </option>
        @endforeach
    </select>
</div>

<div class="col-md-6">
    <label class="form-label">Course</label>
    <select name="course_id" class="form-select" required>
        <option value="">Select course</option>
        @foreach($courses as $course)
            <option value="{{ $course->id }}" {{ (string) old('course_id', optional($enrollment)->course_id) === (string) $course->id ? 'selected' : '' }}>
                {{ $course->course_code }} - {{ $course->title }}
            </option>
        @endforeach
    </select>
</div>

<div class="col-md-4">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        <option value="pending" {{ old('status', optional($enrollment)->status) === 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="approved" {{ old('status', optional($enrollment)->status) === 'approved' ? 'selected' : '' }}>Approved</option>
        <option value="rejected" {{ old('status', optional($enrollment)->status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
        <option value="withdrawn" {{ old('status', optional($enrollment)->status) === 'withdrawn' ? 'selected' : '' }}>Withdrawn</option>
    </select>
</div>

<div class="col-md-4">
    <label class="form-label">Enrolled At</label>
    <input type="date" name="enrolled_at" class="form-control" value="{{ old('enrolled_at', optional(optional($enrollment)->enrolled_at)->format('Y-m-d')) }}">
</div>

@if ($enrollment)
<div class="col-12">
    <label class="form-label">Admission Note (adds to history)</label>
    <textarea name="admission_note" class="form-control" rows="3" placeholder="Reason for status change or update"></textarea>
</div>
<div class="col-12">
    <label class="form-label">Existing Admission History</label>
    <textarea class="form-control" rows="6" readonly>{{ old('admission_history', $enrollment->admission_history) }}</textarea>
</div>
@else
<div class="col-12">
    <label class="form-label">Initial Admission History Note</label>
    <textarea name="admission_history" class="form-control" rows="3">{{ old('admission_history') }}</textarea>
</div>
@endif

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
    <button type="submit" class="btn btn-primary">Save Enrollment</button>
    <a href="{{ route('admin.enrollments.index') }}" class="btn btn-secondary">Cancel</a>
</div>
