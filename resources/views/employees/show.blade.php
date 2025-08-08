@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Employee Details</h2>
    <p><strong>Name:</strong> {{ $employee->first_name }} {{ $employee->last_name }}</p>
    <p><strong>Company:</strong> {{ $employee->company->name }}</p>
    <p><strong>Email:</strong> {{ $employee->email }}</p>
    <p><strong>Phone:</strong> {{ $employee->phone_no }}</p>
    <p><strong>Status:</strong> {{ $employee->status == 1 ? 'Active' : 'Inactive' }}</p>
    @if($employee->profile_image)
        <p><img src="{{ asset('storage/' . $employee->profile_image) }}" width="100"></p>
    @endif
</div>
@endsection
