@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 900px; margin-top: 2rem; margin-bottom: 2rem;">
    <h3>Edit Teacher</h3>

    <form method="POST" action="{{ route('admin.teachers.update', $teacher) }}" class="row g-3">
        @csrf
        @method('PUT')
        @include('admin.teachers.partials.form', ['teacher' => $teacher])
    </form>
</div>
@stop
