@extends('layouts.app')

@section('content')
<h2>Create Company</h2>

@include('companies.form', ['company' => null])
@endsection
