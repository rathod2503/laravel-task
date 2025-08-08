@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Employee</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('employees.update', $employee->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group mb-2">
            <label>First Name</label>
            <input type="text" name="first_name" value="{{ $employee->first_name }}" class="form-control" required>
        </div>

        <div class="form-group mb-2">
            <label>Last Name</label>
            <input type="text" name="last_name" value="{{ $employee->last_name }}" class="form-control" required>
        </div>

        <div class="form-group mb-2">
            <label>Company</label>
            <select name="company_id" class="form-control" required>
                @foreach($companies as $company)
                    <option value="{{ $company->id }}" {{ $company->id == $employee->company_id ? 'selected' : '' }}>
                        {{ $company->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-2">
            <label>Email</label>
            <input type="email" name="email" value="{{ $employee->email }}" class="form-control" required>
        </div>

        <div class="form-group mb-2">
            <label>Phone No</label>
            <input type="text" name="phone_no" value="{{ $employee->phone_no }}" class="form-control" required>
        </div>

        <div class="form-group mb-2">
            <label>Profile Image</label><br>
            @if($employee->profile_image)
                <img src="{{ asset('storage/' . $employee->profile_image) }}" width="50"><br>
            @endif
            <input type="file" name="profile_image" class="form-control">
        </div>

        <div class="form-group mb-2">
            <label>Status</label><br>
            <label><input type="radio" name="status" value="1" {{ $employee->status == 1 ? 'checked' : '' }}> Active</label>
            <label><input type="radio" name="status" value="2" {{ $employee->status == 2 ? 'checked' : '' }}> Inactive</label>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
