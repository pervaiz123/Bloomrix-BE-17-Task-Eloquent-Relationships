@extends('layouts.app')

@section('title', 'Create Designation')

@section('content')
    <div class="card">
        <h1>Create Designation</h1>

        <form method="POST" action="{{ route('designations.store') }}">
            @csrf

            @include('designations.partials.form', [
                'designation' => null,
                'submitLabel' => 'Save Designation',
            ])
        </form>
    </div>
@endsection
