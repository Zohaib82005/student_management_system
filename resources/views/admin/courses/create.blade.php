@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 900px; margin-top: 2rem; margin-bottom: 2rem;">
    <h3>Add Course</h3>

    <form method="POST" action="{{ route('admin.courses.store') }}" class="row g-3">
        @csrf
        @include('admin.courses.partials.form', ['course' => null])
    </form>
</div>
@stop
