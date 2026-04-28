@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 950px; margin-top: 2rem; margin-bottom: 2rem;">
    <h3>Record Fee Payment</h3>
    <form method="POST" action="{{ route('admin.fee-payments.store') }}" class="row g-3">
        @csrf
        @include('admin.fees.payments.partials.form', ['payment' => null])
    </form>
</div>
@stop
