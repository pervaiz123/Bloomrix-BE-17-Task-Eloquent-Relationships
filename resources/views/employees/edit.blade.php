@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')
    <div class="card">
        <h1>Edit Employee: {{ $employee->full_name }}</h1>

        <form method="POST" action="{{ route('employees.update', $employee) }}">
            @csrf
            @method('PUT')

            @include('employees.partials.form', [
                'employee' => $employee,
                'submitLabel' => 'Update Employee',
            ])
        </form>
    </div>
@endsection