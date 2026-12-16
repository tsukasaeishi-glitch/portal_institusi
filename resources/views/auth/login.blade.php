<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Institut Negeri Grifin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md bg-white p-8 rounded shadow">
        <h2 class="text-2xl font-bold mb-6">Masuk ke Panel Admin</h2>
        
        @if ($errors->any())
            <div class="mb-4 text-red-600">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded p-2">
            </div>
            <div>
                <label>Kata Sandi</label>
                <input type="password" name="password" required class="w-full border rounded p-2">
            </div>
            <button type="submit" class="bg-blue-600 text-white p-2 rounded">Masuk</button>
        </form>
    </div>
</body>
</html>
