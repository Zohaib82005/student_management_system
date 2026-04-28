@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 1250px; margin-top: 2rem; margin-bottom: 2rem;">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Fee Payments</h3>
        <a href="{{ route('admin.fee-payments.create') }}" class="btn btn-primary">Record Payment</a>
    </div>

    <div class="row mb-3">
        <div class="col-md-4"><div class="alert alert-secondary">Total Due: {{ number_format($report['total_due'], 2) }}</div></div>
        <div class="col-md-4"><div class="alert alert-success">Total Paid: {{ number_format($report['total_paid'], 2) }}</div></div>
        <div class="col-md-4"><div class="alert alert-warning">Total Balance: {{ number_format($report['total_balance'], 2) }}</div></div>
    </div>

    <table class="table table-bordered table-sm">
        <thead>
            <tr>
                <th>Receipt #</th>
                <th>Student</th>
                <th>Fee Structure</th>
                <th>Due</th>
                <th>Paid</th>
                <th>Balance</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td>{{ $payment->receipt_no }}</td>
                    <td>{{ $payment->student?->name }}</td>
                    <td>{{ $payment->feeStructure?->title }}</td>
                    <td>{{ number_format($payment->amount_due, 2) }}</td>
                    <td>{{ number_format($payment->amount_paid, 2) }}</td>
                    <td>{{ number_format($payment->balance, 2) }}</td>
                    <td>{{ ucfirst($payment->status) }}</td>
                    <td>{{ optional($payment->payment_date)->format('Y-m-d') }}</td>
                    <td>
                        <a href="{{ route('admin.fee-payments.receipt', $payment) }}" class="btn btn-sm btn-info">Receipt</a>
                        <a href="{{ route('admin.fee-payments.edit', $payment) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="{{ route('admin.fee-payments.destroy', $payment) }}" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete payment?')" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9">No payment records found.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $payments->links() }}
</div>
@stop
