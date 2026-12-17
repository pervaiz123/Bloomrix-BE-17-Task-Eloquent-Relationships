@extends('layouts.app')

@section('title', 'Edit Department')

@section('content')
    <div class="card">
        <h1>Edit Department: {{ $department->name }}</h1>

        <form method="POST" action="{{ route('departments.update', $department) }}">
            @csrf
            @method('PUT')

            @include('departments.partials.form', [
                'department' => $department,
                'submitLabel' => 'Update Department',
            ])
        </form>
    </div>
@endsection
