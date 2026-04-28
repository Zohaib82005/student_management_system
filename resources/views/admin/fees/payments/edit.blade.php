@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 950px; margin-top: 2rem; margin-bottom: 2rem;">
    <h3>Edit Fee Payment</h3>
    <form method="POST" action="{{ route('admin.fee-payments.update', $payment) }}" class="row g-3">
        @csrf
        @method('PUT')
        @include('admin.fees.payments.partials.form', ['payment' => $payment])
    </form>
</div>
@stop
