<!DOCTYPE html>
<html>
<head>
    <title>Laravel Task</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container mt-4">
        @auth
            <a href="{{ route('companies.index') }}" class="btn btn-primary me-2">Companies</a> |
            <a href="{{ route('employees.index') }}" class="btn btn-success me-2">Employees</a> |
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth

        <hr>

        @yield('content')
    </div>
</body>
</html>
