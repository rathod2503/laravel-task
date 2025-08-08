@extends('layouts.app')

@section('content')
<h2>Companies</h2>

<a href="{{ route('companies.create') }}" class="btn btn-primary">Add Company</a>

@if (session('success'))
    <div class="alert alert-success mt-2">{{ session('success') }}</div>
@endif

<table class="table mt-3">
    <thead>
        <tr>
            <th>Name</th><th>Email</th><th>Website</th><th>Status</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($companies as $company)
        <tr>
            <td>{{ $company->name }}</td>
            <td>{{ $company->email }}</td>
            <td>{{ $company->website }}</td>
            <td>{{ $company->status == 1 ? 'Active' : 'Inactive' }}</td>
            <td>
                <a href="{{ route('companies.edit', $company->id) }}" class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('companies.destroy', $company->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $companies->links() }}
@endsection
