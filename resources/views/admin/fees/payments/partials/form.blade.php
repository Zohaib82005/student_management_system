<div class="col-md-6">
    <label class="form-label">Student</label>
    <select name="student_id" class="form-select" required>
        <option value="">Select Student</option>
        @foreach($students as $student)
            <option value="{{ $student->id }}" {{ (string) old('student_id', optional($payment)->student_id) === (string) $student->id ? 'selected' : '' }}>{{ $student->name }} ({{ $student->admission_number }})</option>
        @endforeach
    </select>
</div>

<div class="col-md-6">
    <label class="form-label">Fee Structure</label>
    <select name="fee_structure_id" class="form-select" required>
        <option value="">Select Fee Structure</option>
        @foreach($structures as $structure)
            <option value="{{ $structure->id }}" {{ (string) old('fee_structure_id', optional($payment)->fee_structure_id) === (string) $structure->id ? 'selected' : '' }}>{{ $structure->fee_code }} - {{ $structure->title }} ({{ number_format($structure->amount, 2) }})</option>
        @endforeach
    </select>
</div>

<div class="col-md-4">
    <label class="form-label">Amount Paid</label>
    <input type="number" step="0.01" min="0" name="amount_paid" class="form-control" value="{{ old('amount_paid', optional($payment)->amount_paid) }}" required>
</div>

<div class="col-md-4">
    <label class="form-label">Payment Date</label>
    <input type="date" name="payment_date" class="form-control" value="{{ old('payment_date', optional(optional($payment)->payment_date)->format('Y-m-d')) }}">
</div>

<div class="col-md-4">
    <label class="form-label">Payment Method</label>
    <select name="payment_method" class="form-select" required>
        @foreach(['cash' => 'Cash', 'card' => 'Card', 'bank-transfer' => 'Bank Transfer', 'mobile-money' => 'Mobile Money'] as $value => $label)
            <option value="{{ $value }}" {{ old('payment_method', optional($payment)->payment_method ?? 'cash') === $value ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
</div>

<div class="col-12">
    <label class="form-label">Remarks</label>
    <textarea name="remarks" class="form-control" rows="3">{{ old('remarks', optional($payment)->remarks) }}</textarea>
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
    <button type="submit" class="btn btn-primary">Save Payment</button>
    <a href="{{ route('admin.fee-payments.index') }}" class="btn btn-secondary">Cancel</a>
</div>
