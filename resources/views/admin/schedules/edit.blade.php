@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 1000px; margin-top: 2rem; margin-bottom: 2rem;">
    <h3>Edit Class Schedule</h3>
    <form method="POST" action="{{ route('admin.schedules.update', $schedule) }}" class="row g-3">
        @csrf
        @method('PUT')
        @include('admin.schedules.partials.form', ['schedule' => $schedule])
    </form>
</div>
@stop
