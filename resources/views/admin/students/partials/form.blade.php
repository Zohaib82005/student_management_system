<div class="col-md-6">
    <label class="form-label">Full Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', optional($student)->name) }}" required>
</div>

<div class="col-md-6">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="{{ old('email', optional($student)->email) }}" required>
</div>

<div class="col-md-6">
    <label class="form-label">Password {{ $student ? '(Leave blank to keep existing)' : '' }}</label>
    <input type="password" name="password" class="form-control" {{ $student ? '' : 'required' }}>
</div>

<div class="col-md-6">
    <label class="form-label">Confirm Password</label>
    <input type="password" name="password_confirmation" class="form-control" {{ $student ? '' : 'required' }}>
</div>

<div class="col-md-6">
    <label class="form-label">Phone</label>
    <input type="text" name="phone" class="form-control" value="{{ old('phone', optional($student)->phone) }}">
</div>

<div class="col-md-6">
    <label class="form-label">Date of Birth</label>
    <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', optional(optional($student)->date_of_birth)->format('Y-m-d')) }}">
</div>

<div class="col-md-6">
    <label class="form-label">Gender</label>
    <select name="gender" class="form-select">
        <option value="">Select</option>
        <option value="male" {{ old('gender', optional($student)->gender) === 'male' ? 'selected' : '' }}>Male</option>
        <option value="female" {{ old('gender', optional($student)->gender) === 'female' ? 'selected' : '' }}>Female</option>
        <option value="other" {{ old('gender', optional($student)->gender) === 'other' ? 'selected' : '' }}>Other</option>
    </select>
</div>

<div class="col-md-6">
    <label class="form-label">Address</label>
    <input type="text" name="address" class="form-control" value="{{ old('address', optional($student)->address) }}">
</div>

<div class="col-md-6">
    <label class="form-label">Guardian Name</label>
    <input type="text" name="guardian_name" class="form-control" value="{{ old('guardian_name', optional($student)->guardian_name) }}">
</div>

<div class="col-md-6">
    <label class="form-label">Guardian Phone</label>
    <input type="text" name="guardian_phone" class="form-control" value="{{ old('guardian_phone', optional($student)->guardian_phone) }}">
</div>

<div class="col-md-6">
    <label class="form-label">Admission Number</label>
    <input type="text" name="admission_number" class="form-control" value="{{ old('admission_number', optional($student)->admission_number) }}" required>
</div>

<div class="col-md-3">
    <label class="form-label">Grade</label>
    <input type="text" name="grade" class="form-control" value="{{ old('grade', optional($student)->grade) }}">
</div>

<div class="col-md-3">
    <label class="form-label">Section</label>
    <input type="text" name="section" class="form-control" value="{{ old('section', optional($student)->section) }}">
</div>

<div class="col-md-6">
    <label class="form-label">Admission Date</label>
    <input type="date" name="admission_date" class="form-control" value="{{ old('admission_date', optional(optional($student)->admission_date)->format('Y-m-d')) }}">
</div>

<div class="col-md-3">
    <label class="form-label">Admission Status</label>
    <select name="admission_status" class="form-select" required>
        <option value="pending" {{ old('admission_status', optional($student)->admission_status) === 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="admitted" {{ old('admission_status', optional($student)->admission_status) === 'admitted' ? 'selected' : '' }}>Admitted</option>
        <option value="rejected" {{ old('admission_status', optional($student)->admission_status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
    </select>
</div>

<div class="col-md-3">
    <label class="form-label">Profile Active</label>
    <select name="status" class="form-select" required>
        <option value="1" {{ (string) old('status', optional($student)->status ?? 1) === '1' ? 'selected' : '' }}>Yes</option>
        <option value="0" {{ (string) old('status', optional($student)->status ?? 1) === '0' ? 'selected' : '' }}>No</option>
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
    <button type="submit" class="btn btn-primary">Save Student</button>
    <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">Cancel</a>
</div>
