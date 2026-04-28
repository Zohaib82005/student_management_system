<div class="col-md-6">
    <label class="form-label">Teacher Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', optional($teacher)->name) }}" required>
</div>

<div class="col-md-6">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="{{ old('email', optional($teacher)->email) }}" required>
</div>

<div class="col-md-4">
    <label class="form-label">Phone</label>
    <input type="text" name="phone" class="form-control" value="{{ old('phone', optional($teacher)->phone) }}">
</div>

<div class="col-md-4">
    <label class="form-label">Employee ID</label>
    <input type="text" name="employee_id" class="form-control" value="{{ old('employee_id', optional($teacher)->employee_id) }}" required>
</div>

<div class="col-md-4">
    <label class="form-label">Hire Date</label>
    <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date', optional(optional($teacher)->hire_date)->format('Y-m-d')) }}">
</div>

<div class="col-md-8">
    <label class="form-label">Specialization</label>
    <input type="text" name="specialization" class="form-control" value="{{ old('specialization', optional($teacher)->specialization) }}">
</div>

<div class="col-md-4">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        <option value="1" {{ (string) old('status', optional($teacher)->status ?? 1) === '1' ? 'selected' : '' }}>Active</option>
        <option value="0" {{ (string) old('status', optional($teacher)->status ?? 1) === '0' ? 'selected' : '' }}>Inactive</option>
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
    <button type="submit" class="btn btn-primary">Save Teacher</button>
    <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">Cancel</a>
</div>
