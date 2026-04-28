@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 900px; margin-top: 2rem; margin-bottom: 2rem;">
    <h3>Add Enrollment</h3>

    <form method="POST" action="{{ route('admin.enrollments.store') }}" class="row g-3">
        @csrf
        @include('admin.enrollments.partials.form', ['enrollment' => null])
    </form>
</div>
@stop
