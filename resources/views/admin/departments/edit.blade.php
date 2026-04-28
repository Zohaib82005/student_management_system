@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 900px; margin-top: 2rem; margin-bottom: 2rem;">
    <h3>Edit Department</h3>
    <form method="POST" action="{{ route('admin.departments.update', $department) }}" class="row g-3">
        @csrf
        @method('PUT')
        @include('admin.departments.partials.form', ['department' => $department])
    </form>
</div>
@stop
