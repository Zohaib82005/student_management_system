@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 900px; margin-top: 2rem; margin-bottom: 2rem;">
    <h3>Add Department</h3>
    <form method="POST" action="{{ route('admin.departments.store') }}" class="row g-3">
        @csrf
        @include('admin.departments.partials.form', ['department' => null])
    </form>
</div>
@stop
