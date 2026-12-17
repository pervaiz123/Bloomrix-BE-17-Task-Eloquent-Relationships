@extends('layouts.app')

@section('title', 'Create Department')

@section('content')
    <div class="card">
        <h1>Create Department</h1>

        <form method="POST" action="{{ route('departments.store') }}">
            @csrf

            @include('departments.partials.form', [
                'department' => null,
                'submitLabel' => 'Save Department',
            ])
        </form>
    </div>
@endsection
