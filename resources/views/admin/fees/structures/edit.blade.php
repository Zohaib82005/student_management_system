@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 950px; margin-top: 2rem; margin-bottom: 2rem;">
    <h3>Edit Fee Structure</h3>
    <form method="POST" action="{{ route('admin.fee-structures.update', $structure) }}" class="row g-3">
        @csrf
        @method('PUT')
        @include('admin.fees.structures.partials.form', ['structure' => $structure])
    </form>
</div>
@stop
