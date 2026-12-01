<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <style>
        body { font-family: Arial; max-width: 700px; margin: 30px auto; }
        .error { color: red; margin-top: 0; }
        .success { color: green; }
        input { display: block; margin-bottom: 5px; padding: 5px; width: 300px; }
        .box { border: 1px solid #ccc; padding: 10px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <nav>
        <a href="/contacts">All Contacts</a> |
        <a href="/contacts/create">Add Contact</a>
    </nav>
    <hr>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <main>
        @yield('content')
    </main>

    <hr>
    <footer>Copyright 2026</footer>
</body>
</html>