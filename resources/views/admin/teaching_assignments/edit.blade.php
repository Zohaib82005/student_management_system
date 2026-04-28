@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 900px; margin-top: 2rem; margin-bottom: 2rem;">
    <h3>Edit Teaching Assignment</h3>

    <form method="POST" action="{{ route('admin.teaching-assignments.update', $assignment) }}" class="row g-3">
        @csrf
        @method('PUT')
        @include('admin.teaching_assignments.partials.form', ['assignment' => $assignment])
    </form>
</div>
@stop
