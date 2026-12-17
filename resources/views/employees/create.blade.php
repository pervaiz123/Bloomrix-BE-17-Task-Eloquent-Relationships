@extends('layouts.app')

@section('title', 'Register Employee')

@section('content')
    <div class="card">
        <h1>Register New Employee</h1>

        <form method="POST" action="{{ route('employees.store') }}">
            @csrf

            @include('employees.partials.form', [
                'employee' => null,
                'submitLabel' => 'Save Employee',
            ])
        </form>
    </div>
@endsection