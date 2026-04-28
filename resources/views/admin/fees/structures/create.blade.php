@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 950px; margin-top: 2rem; margin-bottom: 2rem;">
    <h3>Create Fee Structure</h3>
    <form method="POST" action="{{ route('admin.fee-structures.store') }}" class="row g-3">
        @csrf
        @include('admin.fees.structures.partials.form', ['structure' => null])
    </form>
</div>
@stop
