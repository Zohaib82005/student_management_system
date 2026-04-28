@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 900px; margin-top: 2rem; margin-bottom: 2rem;">
    <h3>Edit Student Profile</h3>

    <form method="POST" action="{{ route('admin.students.update', $student) }}" class="row g-3">
        @csrf
        @method('PUT')
        @include('admin.students.partials.form', ['student' => $student])
    </form>
</div>
@stop
