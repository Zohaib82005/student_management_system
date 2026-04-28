@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 800px; margin-top: 2rem; margin-bottom: 2rem;">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <h4>Payment Receipt</h4>
            <hr>
            <p><strong>Receipt No:</strong> {{ $payment->receipt_no }}</p>
            <p><strong>Student:</strong> {{ $payment->student?->name }}</p>
            <p><strong>Fee Structure:</strong> {{ $payment->feeStructure?->title }}</p>
            <p><strong>Department:</strong> {{ $payment->feeStructure?->department?->name ?? '-' }}</p>
            <p><strong>Course:</strong> {{ $payment->feeStructure?->course?->title ?? '-' }}</p>
            <p><strong>Amount Due:</strong> {{ number_format($payment->amount_due, 2) }}</p>
            <p><strong>Amount Paid:</strong> {{ number_format($payment->amount_paid, 2) }}</p>
            <p><strong>Balance:</strong> {{ number_format($payment->balance, 2) }}</p>
            <p><strong>Status:</strong> {{ ucfirst($payment->status) }}</p>
            <p><strong>Payment Date:</strong> {{ optional($payment->payment_date)->format('Y-m-d') }}</p>
            <p><strong>Payment Method:</strong> {{ ucfirst($payment->payment_method) }}</p>
            <p><strong>Remarks:</strong> {{ $payment->remarks ?? '-' }}</p>

            <a href="{{ route('admin.fee-payments.index') }}" class="btn btn-secondary">Back</a>
            <button onclick="window.print()" class="btn btn-primary">Print Receipt</button>
        </div>
    </div>
</div>
@stop
