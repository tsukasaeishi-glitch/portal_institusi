<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Institut Negeri Grifin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=Lato:wght@400;700&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body min-h-screen flex items-center justify-center p-4 sm:p-gutter-xl">
    <main class="w-full max-w-4xl bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden shadow-sm grid grid-cols-1 lg:grid-cols-12">
        {{-- Left Brand Panel --}}
        <section class="hidden lg:flex lg:col-span-5 bg-light-primary-container text-light-on-primary p-gutter-xl flex-col justify-between gap-gutter-xl">
            <div class="flex flex-col gap-gutter-lg">
                <div class="flex items-center gap-gutter-md">
                    <svg width="44" height="44" viewBox="0 0 42 42" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M21 2L38 8V20C38 30.2 30.7 37.8 21 40C11.3 37.8 4 30.2 4 20V8L21 2Z" fill="#00142F" stroke="#D4A017" stroke-width="2"></path>
                        <path d="M13 15H29V18H22.5V30H19.5V18H13V15Z" fill="#FFFFFF"></path>
                        <circle cx="21" cy="11" r="2.2" fill="#D4A017"></circle>
                    </svg>
                    <div class="flex flex-col">
                        <span class="font-headline text-title-lg text-light-on-primary">Institut Negeri Grifin</span>
                        <span class="font-label text-label-md text-gold-accent">Sistem Manajemen Portal</span>
                    </div>
                </div>

                <div class="flex flex-col gap-gutter-sm">
                    <h1 class="font-headline text-headline-lg text-light-on-primary text-balance">
                        Gerbang Administrasi Konten Resmi
                    </h1>
                    <p class="font-body text-body-md text-light-on-primary-container text-pretty">
                        Masuk menggunakan akun staf Humas atau operator fakultas untuk mengelola berita, pengumuman akademik, dan informasi kampus.
                    </p>
                </div>
            </div>

            <div class="pt-gutter-md border-t border-light-primary flex flex-col gap-gutter-sm">
                <a href="{{ route('portal.home') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-gold-accent hover:text-light-secondary-container transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Beranda Portal</span>
                </a>
                <span class="font-body text-body-sm text-light-on-primary-container">Bantuan teknis: helpdesk@grifin.ac.id</span>
            </div>
        </section>

        {{-- Right Login Form --}}
        <section class="lg:col-span-7 p-gutter-lg sm:p-gutter-xl flex flex-col justify-center gap-gutter-lg">
            <header class="flex flex-col gap-gutter-xs">
                <h2 class="font-headline text-headline-md text-light-primary">Masuk ke Panel Admin</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Silakan masukkan kredensial resmi institusi Anda.</p>
            </header>

            @if ($errors->any())
                <div class="rounded border border-light-error/30 bg-light-error-container text-light-on-error-container px-gutter-md py-2.5 text-body-sm font-body" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="flex flex-col gap-gutter-md">
                @csrf

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-on-surface">Email Institusi</span>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">mail</span>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="nama@grifin.ac.id"
                            inputmode="email"
                            autocomplete="username"
                            class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-gutter-md py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                    </div>
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-on-surface">Kata Sandi</span>
                    <div class="relative flex items-center" x-data="{ show: false }">
                        <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">lock</span>
                        <input
                            type="password"
                            name="password"
                            x-ref="password"
                            :type="show ? 'text' : 'password'"
                            required
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password"
                            class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-12 py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                        <button
                            type="button"
                            @click="show = ! show; $nextTick(() => $refs.password.focus())"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute right-3 text-light-on-surface-variant hover:text-light-primary"
                        >
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true" x-text="show ? 'visibility_off' : 'visibility'">visibility</span>
                        </button>
                    </div>
                </label>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-accent transition-colors duration-state-change">
                    <span>Masuk ke Dashboard</span>
                </button>

                <a href="{{ route('portal.home') }}" class="lg:hidden inline-flex items-center gap-gutter-xs font-label text-label-md text-light-primary hover:text-light-secondary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Beranda Portal</span>
                </a>
            </form>
        </section>
    </main>
</body>
</html>
