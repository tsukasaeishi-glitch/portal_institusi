<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-slate-800 text-white p-6">
            <h2 class="text-xl font-bold mb-6">Portal Admin</h2>
            <nav class="flex flex-col gap-2">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-300">Dashboard</a>
                <a href="{{ route('admin.posts.index') }}" class="hover:text-blue-300">Berita & Pengumuman</a>
                @can('viewAny', \App\Models\Page::class)
                    <a href="{{ route('admin.pages.index') }}" class="hover:text-blue-300">Halaman Statis</a>
                    <a href="{{ route('admin.study-programs.index') }}" class="hover:text-blue-300">Program Studi</a>
                    <a href="{{ route('admin.facilities.index') }}" class="hover:text-blue-300">Fasilitas</a>
                    <a href="{{ route('admin.hero-slides.index') }}" class="hover:text-blue-300">Hero Slider</a>
                    <a href="{{ route('admin.testimonials.index') }}" class="hover:text-blue-300">Testimoni</a>
                    <a href="{{ route('admin.site-links.index') }}" class="hover:text-blue-300">Tautan Sistem</a>
                @endcan
                @can('viewAny', \App\Models\User::class)
                    <a href="{{ route('admin.users.index') }}" class="hover:text-blue-300 text-red-300">Kelola Pengguna</a>
                @endcan
                <form action="{{ route('logout') }}" method="POST" class="mt-6">@csrf<button class="text-red-400">Logout</button></form>
            </nav>
        </aside>
        <main class="flex-1">
            @if ($errors->any())
                <div class="m-6 mb-0 rounded border border-red-300 bg-red-50 p-4 text-sm text-red-700">
                    <p class="font-semibold mb-1">Periksa kembali data yang dikirim:</p>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
