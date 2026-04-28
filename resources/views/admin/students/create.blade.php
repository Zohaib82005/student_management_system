@extends('layouts/layout')

@section('content')
<div class="container" style="max-width: 900px; margin-top: 2rem; margin-bottom: 2rem;">
    <h3>Add Student Profile</h3>

    <form method="POST" action="{{ route('admin.students.store') }}" class="row g-3">
        @csrf
        @include('admin.students.partials.form', ['student' => null])
    </form>
</div>
@stop
