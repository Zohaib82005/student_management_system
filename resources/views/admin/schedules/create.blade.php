@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 1000px; margin-top: 2rem; margin-bottom: 2rem;">
    <h3>Create Class Schedule</h3>
    <form method="POST" action="{{ route('admin.schedules.store') }}" class="row g-3">
        @csrf
        @include('admin.schedules.partials.form', ['schedule' => null])
    </form>
</div>
@stop
