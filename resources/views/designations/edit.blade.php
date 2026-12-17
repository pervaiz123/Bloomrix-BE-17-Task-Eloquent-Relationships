@extends('layouts.app')

@section('title', 'Edit Designation')

@section('content')
    <div class="card">
        <h1>Edit Designation: {{ $designation->name }}</h1>

        <form method="POST" action="{{ route('designations.update', $designation) }}">
            @csrf
            @method('PUT')

            @include('designations.partials.form', [
                'designation' => $designation,
                'submitLabel' => 'Update Designation',
            ])
        </form>
    </div>
@endsection
