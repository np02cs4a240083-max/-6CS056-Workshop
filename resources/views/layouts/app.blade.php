
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Student Management System')</title>

    <link rel="stylesheet" href="{{ asset('css/students.css') }}">
</head>

<body>

    <nav class="navbar">
        <h2>Student Management</h2>

        <div>
            <a href="{{ route('students.index') }}">Students</a>
            <a href="{{ route('students.create') }}">Register</a>
        </div>
    </nav>

    <main class="container">

        @yield('content')

    </main>

    <footer class="footer">
        Student Management System &copy; {{ date('Y') }}
    </footer>

</body>
</html>
