@extends('layouts.public')

@section('title', 'Berita & Warta Kampus — Institut Negeri Grifin')

@section('content')
    <section class="bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin py-gutter-xl flex flex-col gap-gutter-md">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-sm text-body-sm text-light-on-surface-variant">
                <a href="{{ route('portal.home') }}" class="hover:text-light-primary">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-light-primary font-bold">Berita &amp; Warta Kampus</span>
            </nav>

            <x-section-title
                eyebrow="Informasi Resmi"
                title="Berita & Warta Kampus"
                description="Liputan kegiatan akademik, prestasi, dan informasi resmi Institut Negeri Grifin."
                heading-tag="h1"
            />
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin py-gutter-xl flex flex-col gap-gutter-xl">
        {{-- Search & Category Filter --}}
        <form action="{{ route('portal.news.index') }}" method="GET" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md">
            <div class="flex flex-wrap items-center gap-gutter-xs" role="group" aria-label="Filter kategori berita">
                @foreach ($categories as $category)
                    <a
                        href="{{ route('portal.news.index', array_filter(['kategori' => $category === 'Semua' ? null : $category, 'q' => $search ?: null])) }}"
                        @class([
                            'px-3.5 py-1.5 rounded-full font-label text-label-md transition-colors duration-state-change',
                            'bg-light-primary text-light-on-primary' => $activeCategory === $category,
                            'bg-light-surface-container text-light-on-surface-variant hover:bg-light-surface-variant' => $activeCategory !== $category,
                        ])
                    >
                        {{ $category }}
                    </a>
                @endforeach
            </div>

            <div class="flex items-center gap-gutter-sm w-full lg:w-80">
                @if ($activeCategory !== 'Semua')
                    <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                @endif
                <label class="relative flex items-center flex-1">
                    <span class="sr-only">Cari berita</span>
                    <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari judul berita..."
                        class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low pl-10 pr-gutter-md py-2 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none"
                    >
                </label>
                <button
                    type="submit"
                    class="inline-flex items-center justify-center px-gutter-md py-2 rounded-lg bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change shrink-0"
                >
                    Cari
                </button>
            </div>
        </form>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            {{-- News Grid (8 cols) --}}
            <div class="lg:col-span-8">
                @if ($posts->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                        @foreach ($posts as $item)
                            <x-news-card :article="$item" />
                        @endforeach
                    </div>
                    <div class="mt-gutter-xl">{{ $posts->links() }}</div>
                @else
                    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-xl text-center flex flex-col items-center gap-gutter-md">
                        <span class="material-symbols-outlined text-display-md text-light-on-surface-variant" aria-hidden="true">newspaper</span>
                        <div class="flex flex-col gap-gutter-xs">
                            <h2 class="font-title text-title-lg text-light-primary">Berita Tidak Ditemukan</h2>
                            <p class="font-body text-body-md text-light-on-surface-variant">
                                Tidak ada artikel yang cocok dengan kata kunci atau kategori yang dipilih.
                            </p>
                        </div>
                        <a
                            href="{{ route('portal.news.index') }}"
                            class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-lg bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change"
                        >
                            Reset Pencarian
                        </a>
                    </div>
                @endif
            </div>

            {{-- Announcements Sidebar (4 cols) --}}
            <aside class="lg:col-span-4 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between pb-gutter-sm border-b border-light-outline-variant">
                    <h2 class="font-title text-title-lg text-light-primary">Pengumuman Akademik</h2>
                    <span class="material-symbols-outlined text-title-lg text-light-secondary" aria-hidden="true">campaign</span>
                </div>
                <ul class="divide-y divide-light-outline-variant flex flex-col">
                    @forelse ($announcements as $announcement)
                        <li class="py-3 first:pt-0 last:pb-0">
                            <a href="{{ route('portal.news.show', $announcement->slug) }}" class="group flex flex-col gap-1">
                                <span class="font-mono text-mono-md text-light-secondary tabular-nums">
                                    {{ $announcement->published_at?->translatedFormat('d M Y') ?? '-' }}
                                </span>
                                <span class="font-title text-title-md text-light-on-surface group-hover:text-light-primary transition-colors duration-state-change">
                                    {{ $announcement->title }}
                                </span>
                            </a>
                        </li>
                    @empty
                        <li class="font-body text-body-sm text-light-on-surface-variant">Belum ada pengumuman.</li>
                    @endforelse
                </ul>
            </aside>
        </div>
    </section>
@endsection
