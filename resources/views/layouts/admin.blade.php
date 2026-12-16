<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.posts.index') }}">Berita</a>
        <form action="{{ route('logout') }}" method="POST">@csrf<button>Logout</button></form>
    </nav>
    <main>@yield('content')</main>
</body>
</html>
