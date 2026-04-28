@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 900px; margin-top: 2rem; margin-bottom: 2rem;">
    <h3>Register Teacher</h3>

    <form method="POST" action="{{ route('admin.teachers.store') }}" class="row g-3">
        @csrf
        @include('admin.teachers.partials.form', ['teacher' => null])
    </form>
</div>
@stop
