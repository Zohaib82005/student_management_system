@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 900px; margin-top: 2rem; margin-bottom: 2rem;">
    <h3>Create Teaching Assignment</h3>

    <form method="POST" action="{{ route('admin.teaching-assignments.store') }}" class="row g-3">
        @csrf
        @include('admin.teaching_assignments.partials.form', ['assignment' => null])
    </form>
</div>
@stop
