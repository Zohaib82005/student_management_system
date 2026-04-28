@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 900px; margin-top: 2rem; margin-bottom: 2rem;">
    <h3>Edit Enrollment</h3>

    <form method="POST" action="{{ route('admin.enrollments.update', $enrollment) }}" class="row g-3">
        @csrf
        @method('PUT')
        @include('admin.enrollments.partials.form', ['enrollment' => $enrollment])
    </form>
</div>
@stop
