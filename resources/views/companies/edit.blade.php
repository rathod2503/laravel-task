@extends('layouts.app')

@section('content')
<h2>Edit Company</h2>

@include('companies.form', ['company' => $company])
@endsection
