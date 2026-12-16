@php
    $adminUser = auth()->user();
    $isAdmin = $adminUser?->isAdmin() ?? false;
    $postCount = \App\Models\Post::count();

    $adminNav = array_values(array_filter([
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'dashboard', 'active' => 'admin.dashboard', 'show' => true],
        ['label' => 'Berita & Pengumuman', 'route' => 'admin.posts.index', 'icon' => 'newspaper', 'active' => 'admin.posts.*', 'show' => true, 'badge' => $postCount],
        ['label' => 'Halaman Statis', 'route' => 'admin.pages.index', 'icon' => 'article', 'active' => 'admin.pages.*', 'show' => $isAdmin],
        ['label' => 'Program Studi', 'route' => 'admin.study-programs.index', 'icon' => 'school', 'active' => 'admin.study-programs.*', 'show' => $isAdmin],
        ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'icon' => 'apartment', 'active' => 'admin.facilities.*', 'show' => $isAdmin],
        ['label' => 'Hero Slider', 'route' => 'admin.hero-slides.index', 'icon' => 'slideshow', 'active' => 'admin.hero-slides.*', 'show' => $isAdmin],
        ['label' => 'Testimoni', 'route' => 'admin.testimonials.index', 'icon' => 'format_quote', 'active' => 'admin.testimonials.*', 'show' => $isAdmin],
        ['label' => 'Tautan Sistem', 'route' => 'admin.site-links.index', 'icon' => 'link', 'active' => 'admin.site-links.*', 'show' => $isAdmin],
        ['label' => 'Pengguna', 'route' => 'admin.users.index', 'icon' => 'manage_accounts', 'active' => 'admin.users.*', 'show' => $isAdmin],
    ], fn ($item) => $item['show']));

    $initials = $adminUser
        ? \Illuminate\Support\Str::of($adminUser->name)->explode(' ')->filter()->map(fn ($p) => \Illuminate\Support\Str::substr($p, 0, 1))->take(2)->implode('')
        : 'AD';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin') — Institut Negeri Grifin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=Lato:wght@400;700&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body min-h-screen flex">
    {{-- Sidebar (desktop) --}}
    <aside class="hidden lg:flex w-[260px] shrink-0 bg-light-primary-container text-light-on-primary min-h-screen flex-col justify-between border-r border-light-primary sticky top-0 h-screen overflow-y-auto">
        <div class="flex flex-col gap-gutter-xl p-gutter-lg">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm">
                <svg width="36" height="36" viewBox="0 0 42 42" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M21 2L38 8V20C38 30.2 30.7 37.8 21 40C11.3 37.8 4 30.2 4 20V8L21 2Z" fill="#00142F" stroke="#D4A017" stroke-width="2"></path>
                    <path d="M13 15H29V18H22.5V30H19.5V18H13V15Z" fill="#FFFFFF"></path>
                    <circle cx="21" cy="11" r="2.2" fill="#D4A017"></circle>
                </svg>
                <div class="flex flex-col">
                    <span class="font-headline text-title-md text-light-on-primary leading-tight">Institut Negeri Grifin</span>
                    <span class="font-label text-label-md text-gold-accent">Panel Admin</span>
                </div>
            </a>

            <nav aria-label="Menu Admin" class="flex flex-col gap-gutter-xs">
                @foreach ($adminNav as $item)
                    @php $isActive = request()->routeIs($item['active']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        @class([
                            'flex items-center justify-between px-3 py-2.5 rounded transition-colors duration-state-change',
                            'bg-light-primary text-light-on-primary border-l-4 border-gold-accent' => $isActive,
                            'text-light-on-primary-container hover:bg-light-primary hover:text-light-on-primary' => ! $isActive,
                        ])
                    >
                        <span class="flex items-center gap-gutter-sm">
                            <span @class([
                                'material-symbols-outlined text-title-lg',
                                'text-gold-accent' => $isActive,
                            ]) aria-hidden="true">{{ $item['icon'] }}</span>
                            <span class="font-label text-label-lg">{{ $item['label'] }}</span>
                        </span>
                        @isset($item['badge'])
                            <span class="inline-flex items-center justify-center min-w-6 h-6 px-1.5 rounded-full bg-gold-accent text-on-gold-accent font-label text-label-md tabular-nums">
                                {{ $item['badge'] }}
                            </span>
                        @endisset
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="p-gutter-lg border-t border-light-primary flex flex-col gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
                <div class="w-9 h-9 rounded-full bg-gold-accent text-on-gold-accent flex items-center justify-center font-label text-label-md shrink-0">{{ $initials }}</div>
                <div class="flex flex-col min-w-0">
                    <span class="font-label text-label-lg text-light-on-primary truncate">{{ $adminUser->name ?? 'Administrator' }}</span>
                    <span class="font-body text-body-sm text-light-on-primary-container">{{ $isAdmin ? 'Administrator' : 'Editor' }}</span>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="inline-flex items-center gap-gutter-xs text-label-md font-label text-light-on-primary-container hover:text-gold-accent transition-colors duration-state-change pt-1">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                    <span>Keluar dari Sesi</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Workspace --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-light-surface-container-lowest border-b border-light-outline-variant px-4 sm:px-gutter-xl py-4 flex flex-col gap-gutter-md lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-col">
                <span class="font-label text-label-md text-light-on-surface-variant">@yield('eyebrow', 'Panel Administrasi • Ringkasan Sistem')</span>
                <h1 class="font-headline text-headline-md text-light-primary">@yield('title', 'Dashboard Admin')</h1>
            </div>
            <div class="flex flex-wrap items-center gap-gutter-md">
                <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ now()->locale('id')->translatedFormat('d F Y') }}</span>
                <a href="{{ route('portal.home') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                    <span>Lihat Portal Publik</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                </a>
                @hasSection('actions')
                    @yield('actions')
                @endif
            </div>
        </header>

        {{-- Mobile navigation --}}
        <nav aria-label="Menu Admin Mobile" class="lg:hidden bg-light-primary-container text-light-on-primary px-4 py-2 flex gap-2 overflow-x-auto">
            @foreach ($adminNav as $item)
                @php $isActive = request()->routeIs($item['active']); @endphp
                <a
                    href="{{ route($item['route']) }}"
                    @class([
                        'shrink-0 inline-flex items-center gap-1.5 px-3 py-2 rounded font-label text-label-md transition-colors',
                        'bg-light-primary border-b-2 border-gold-accent text-light-on-primary' => $isActive,
                        'text-light-on-primary-container' => ! $isActive,
                    ])
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['icon'] }}</span>
                    {{ $item['label'] }}
                </a>
            @endforeach
            <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 rounded font-label text-label-md text-light-on-primary-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                    Keluar
                </button>
            </form>
        </nav>

        <main class="p-4 sm:p-gutter-xl flex flex-col gap-gutter-xl min-w-0">
            @if (session('success'))
                <div class="rounded-md border border-on-success-container/30 bg-success-container text-on-success-container px-gutter-md py-3 text-body-sm font-body" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-md border border-light-error/30 bg-light-error-container text-light-on-error-container px-gutter-md py-3 text-body-sm font-body" role="alert">
                    <p class="font-label text-label-lg mb-1">Periksa kembali data yang dikirim:</p>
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
