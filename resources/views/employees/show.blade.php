@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Employee Details</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $employee->name }}</h5>
            <p class="card-text"><strong>Email:</strong> {{ $employee->email }}</p>
            <p class="card-text"><strong>Phone:</strong> {{ $employee->phone }}</p>
            <p class="card-text"><strong>Position:</strong> {{ $employee->position }}</p>
            <p class="card-text"><strong>Languages:</strong> {{ $employee->languages->pluck('name')->join(', ') }}</p>
        </div>
    </div>
    <a href="{{ route('employees.index') }}" class="btn btn-secondary mt-3">Back</a>
    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning mt-3">Edit</a>
</div>
@endsection