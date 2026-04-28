@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 900px; margin-top: 2rem; margin-bottom: 2rem;">
    <h3>Edit Course</h3>

    <form method="POST" action="{{ route('admin.courses.update', $course) }}" class="row g-3">
        @csrf
        @method('PUT')
        @include('admin.courses.partials.form', ['course' => $course])
    </form>
</div>
@stop
