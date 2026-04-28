<div class="col-md-6">
    <label class="form-label">Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', optional($department)->name) }}" required>
</div>

<div class="col-md-6">
    <label class="form-label">Code</label>
    <input type="text" name="code" class="form-control" value="{{ old('code', optional($department)->code) }}" required>
</div>

<div class="col-12">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="3">{{ old('description', optional($department)->description) }}</textarea>
</div>

<div class="col-md-4">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        <option value="1" {{ (string) old('status', optional($department)->status ?? 1) === '1' ? 'selected' : '' }}>Active</option>
        <option value="0" {{ (string) old('status', optional($department)->status ?? 1) === '0' ? 'selected' : '' }}>Inactive</option>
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
    <button type="submit" class="btn btn-primary">Save Department</button>
    <a href="{{ route('admin.departments.index') }}" class="btn btn-secondary">Cancel</a>
</div>
