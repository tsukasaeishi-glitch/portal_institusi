@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'portal.home', 'active' => request()->routeIs('portal.home')],
        ['label' => 'Profil', 'route' => 'portal.profile', 'active' => request()->routeIs('portal.profile')],
        ['label' => 'Program Studi', 'route' => 'portal.programs', 'active' => request()->routeIs('portal.programs')],
        ['label' => 'Fasilitas', 'route' => 'portal.facilities', 'active' => request()->routeIs('portal.facilities')],
        ['label' => 'Berita', 'route' => 'portal.news.index', 'active' => request()->routeIs('portal.news.*')],
    ];
@endphp

<div x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-30">
    {{-- Top Utility Bar --}}
    <div class="bg-light-primary text-light-on-primary border-b border-light-primary-container">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin py-2 flex items-center justify-between gap-gutter-md">
            <div class="flex items-center gap-gutter-sm min-w-0">
                <span class="material-symbols-outlined text-body-md text-gold-accent shrink-0" aria-hidden="true">verified</span>
                <span class="font-label text-label-md text-light-on-primary-container truncate">
                    Terakreditasi Unggul • Portal Resmi Institut Negeri Grifin
                </span>
            </div>
            <div class="hidden md:flex items-center gap-gutter-lg shrink-0">
                <a href="#sistem-informasi" class="font-label text-label-md text-light-on-primary hover:text-gold-accent transition-colors duration-state-change">SIAKAD</a>
                <a href="#sistem-informasi" class="font-label text-label-md text-light-on-primary hover:text-gold-accent transition-colors duration-state-change">E-Learning</a>
                <a href="#sistem-informasi" class="font-label text-label-md text-light-on-primary hover:text-gold-accent transition-colors duration-state-change">Perpustakaan</a>
                <a href="#sistem-informasi" class="font-label text-label-md text-gold-accent hover:text-light-secondary-container transition-colors duration-state-change">Portal Admin</a>
            </div>
        </div>
    </div>

    {{-- Main Navbar --}}
    <header class="bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin py-3.5 lg:py-4 flex items-center justify-between gap-gutter-md lg:gap-gutter-lg">
            <a href="{{ route('portal.home') }}" class="flex items-center gap-3 sm:gap-gutter-md shrink-0 min-w-0">
                <svg width="42" height="42" viewBox="0 0 42 42" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="w-9 h-9 sm:w-[42px] sm:h-[42px] shrink-0">
                    <path d="M21 2L38 8V20C38 30.2 30.7 37.8 21 40C11.3 37.8 4 30.2 4 20V8L21 2Z" fill="#0F294A" stroke="#D4A017" stroke-width="2"></path>
                    <path d="M13 15H29V18H22.5V30H19.5V18H13V15Z" fill="#FFFFFF"></path>
                    <circle cx="21" cy="11" r="2.2" fill="#D4A017"></circle>
                </svg>
                <div class="flex flex-col min-w-0">
                    <span class="font-headline text-title-md sm:text-title-lg text-light-primary leading-tight truncate">Institut Negeri Grifin</span>
                    <span class="font-label text-label-sm sm:text-label-md text-light-on-surface-variant truncate">Cendekia • Inovatif • Berintegritas</span>
                </div>
            </a>

            <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-lg">
                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        @class([
                            'font-label text-label-lg pb-1 transition-colors duration-state-change',
                            'text-light-primary border-b-2 border-gold-accent' => $item['active'],
                            'text-light-on-surface-variant hover:text-light-primary' => ! $item['active'],
                        ])
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-gutter-sm shrink-0">
                <a href="{{ route('portal.programs') }}" class="hidden lg:inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-lg bg-gold-accent text-on-gold-accent font-label text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change shrink-0">
                    Pendaftaran PMB
                </a>

                <button
                    type="button"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    :aria-expanded="mobileMenuOpen.toString()"
                    aria-controls="mobile-nav-drawer"
                    aria-label="Buka menu navigasi"
                    class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change"
                >
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true" x-text="mobileMenuOpen ? 'close' : 'menu'">menu</span>
                </button>
            </div>
        </div>

        {{-- Mobile Navigation Drawer (Alpine.js) --}}
        <div
            id="mobile-nav-drawer"
            x-cloak
            x-show="mobileMenuOpen"
            x-transition:enter="transition ease-surface-enter duration-surface-enter"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-surface-exit duration-surface-exit"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            @click.outside="mobileMenuOpen = false"
            class="lg:hidden border-t border-light-outline-variant bg-light-surface-container-lowest"
        >
            <nav aria-label="Navigasi Mobile" class="max-w-7xl mx-auto px-4 sm:px-6 py-gutter-md flex flex-col gap-1">
                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        @click="mobileMenuOpen = false"
                        @class([
                            'px-3 py-2.5 rounded-lg font-label text-label-lg transition-colors duration-state-change',
                            'bg-light-surface-container-low text-light-primary border-l-4 border-gold-accent' => $item['active'],
                            'text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-primary' => ! $item['active'],
                        ])
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <div class="pt-gutter-sm mt-gutter-xs border-t border-light-outline-variant flex flex-col gap-gutter-sm">
                    <a
                        href="{{ route('portal.programs') }}"
                        @click="mobileMenuOpen = false"
                        class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-lg bg-gold-accent text-on-gold-accent font-label text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change"
                    >
                        Pendaftaran PMB
                    </a>
                    <div class="flex flex-wrap items-center gap-x-gutter-md gap-y-1 pt-1 px-1">
                        <a href="#sistem-informasi" @click="mobileMenuOpen = false" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary">SIAKAD</a>
                        <a href="#sistem-informasi" @click="mobileMenuOpen = false" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary">E-Learning</a>
                        <a href="#sistem-informasi" @click="mobileMenuOpen = false" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary">Perpustakaan</a>
                    </div>
                </div>
            </nav>
        </div>
    </header>
</div>
