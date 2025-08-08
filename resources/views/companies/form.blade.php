@if ($errors->any())
    <div class="alert alert-danger">
        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ isset($company) ? route('companies.update', $company->id) : route('companies.store') }}" method="POST">
    @csrf
    @if(isset($company)) @method('PUT') @endif

    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $company->name ?? '') }}" class="form-control">
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $company->email ?? '') }}" class="form-control">
    </div>

    <div class="form-group">
        <label>Website</label>
        <input type="text" name="website" value="{{ old('website', $company->website ?? '') }}" class="form-control">
    </div>

    <div class="form-group">
        <label>Status</label><br>
        <label><input type="radio" name="status" value="1" {{ old('status', $company->status ?? '') == 1 ? 'checked' : '' }}> Active</label>
        <label><input type="radio" name="status" value="2" {{ old('status', $company->status ?? '') == 2 ? 'checked' : '' }}> Inactive</label>
    </div>

    <button type="submit" class="btn btn-success mt-2">Save</button>
</form>
