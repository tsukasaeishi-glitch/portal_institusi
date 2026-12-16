@extends('layouts.public')

@section('title', $post->title . ' — Institut Negeri Grifin')

@php
    use App\Support\Media;
    use Illuminate\Support\Str;

    $isAnnouncement = $post->type === 'announcement';
    $category = $isAnnouncement ? 'Pengumuman' : 'Berita';
    $paragraphs = array_values(array_filter(preg_split('/\r\n|\r|\n/', trim($post->content))));
@endphp

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin py-gutter-xl w-full flex flex-col gap-gutter-lg">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-sm text-body-sm text-light-on-surface-variant">
            <a href="{{ route('portal.home') }}" class="hover:text-light-primary">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('portal.news.index') }}" class="hover:text-light-primary">Berita &amp; Warta Kampus</a>
            <span aria-hidden="true">/</span>
            <span class="text-light-primary font-bold truncate max-w-xs sm:max-w-md">{{ $post->title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            {{-- Detail Berita (8 cols) --}}
            <article class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg">
                <header class="flex flex-col gap-gutter-sm">
                    <div class="flex flex-wrap items-center gap-gutter-md">
                        <span @class([
                            'inline-flex items-center px-3 py-0.5 rounded-full font-label text-label-md',
                            'bg-light-secondary-container text-light-on-secondary-container' => $isAnnouncement,
                            'bg-light-surface-variant text-light-on-surface-variant' => ! $isAnnouncement,
                        ])>
                            {{ $category }}
                        </span>
                        <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">
                            {{ $post->published_at?->translatedFormat('d F Y') ?? '-' }}
                        </span>
                    </div>

                    <h1 class="font-display text-display-md-mobile md:text-display-md text-light-primary text-balance">
                        {{ $post->title }}
                    </h1>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pt-gutter-xs border-t border-light-outline-variant">
                        <span class="font-body text-body-sm text-light-on-surface-variant">Oleh: {{ $post->user->name ?? 'Humas' }}</span>
                    </div>
                </header>

                @if ($post->image)
                    <img
                        src="{{ Media::url($post->image) }}"
                        alt="{{ $post->title }}"
                        class="w-full h-60 sm:h-80 object-cover rounded-md border border-light-outline-variant"
                    >
                @endif

                <div class="flex flex-col gap-gutter-md max-w-prose">
                    @forelse ($paragraphs as $index => $paragraph)
                        <p @class([
                            'font-body text-pretty',
                            'text-body-lg text-light-on-surface font-bold' => $index === 0,
                            'text-body-md text-light-on-surface' => $index !== 0,
                        ])>
                            {{ $paragraph }}
                        </p>
                    @empty
                        <p class="font-body text-body-md text-light-on-surface">Konten belum tersedia.</p>
                    @endforelse
                </div>

                <footer class="pt-gutter-md border-t border-light-outline-variant flex items-center justify-between">
                    <a href="{{ route('portal.news.index') }}" class="font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                        ← Kembali ke Daftar Berita
                    </a>
                </footer>
            </article>

            {{-- Daftar Berita & Filter (4 cols, Alpine.js) --}}
            <aside
                x-data="{
                    search: '',
                    category: 'Semua',
                    matches(title, cat) {
                        const matchCat = this.category === 'Semua' || cat === this.category;
                        const matchText = this.search.trim() === '' || title.toLowerCase().includes(this.search.trim().toLowerCase());
                        return matchCat && matchText;
                    }
                }"
                class="lg:col-span-4 flex flex-col gap-gutter-md"
            >
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                    <h2 class="font-title text-headline-sm text-light-primary">Daftar Berita Kampus</h2>

                    {{-- Search Input --}}
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="sr-only">Cari berita</span>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                            <input
                                type="search"
                                x-model="search"
                                placeholder="Cari judul berita..."
                                class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low pl-10 pr-gutter-md py-2 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none"
                            >
                        </div>
                    </label>

                    {{-- Category Filter --}}
                    <div class="flex flex-wrap gap-gutter-xs" role="group" aria-label="Filter kategori berita">
                        @foreach ($categories as $filterCategory)
                            <button
                                type="button"
                                @click="category = @js($filterCategory)"
                                :class="category === @js($filterCategory)
                                    ? 'px-3 py-1 rounded-full bg-light-primary text-light-on-primary font-label text-label-md transition-colors duration-state-change'
                                    : 'px-3 py-1 rounded-full bg-light-surface-container text-light-on-surface-variant font-label text-label-md hover:bg-light-surface-variant transition-colors duration-state-change'"
                            >
                                {{ $filterCategory }}
                            </button>
                        @endforeach
                    </div>

                    {{-- News List --}}
                    <div class="flex flex-col divide-y divide-light-outline-variant">
                        @foreach ($allNews as $item)
                            @php
                                $itemCategory = $item->type === 'announcement' ? 'Pengumuman' : 'Berita';
                            @endphp
                            <a
                                href="{{ route('portal.news.show', $item->slug) }}"
                                x-show="matches(@js($item->title), @js($itemCategory))"
                                @class([
                                    'text-left py-3 first:pt-0 last:pb-0 flex flex-col gap-1 rounded px-2 -mx-2 transition-colors duration-state-change',
                                    'bg-light-surface-container-low' => $item->slug === $post->slug,
                                    'hover:bg-light-surface-container-low' => $item->slug !== $post->slug,
                                ])
                            >
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-label text-label-md text-light-secondary">{{ $itemCategory }}</span>
                                    <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">
                                        {{ $item->published_at?->translatedFormat('d M Y') ?? '-' }}
                                    </span>
                                </div>
                                <span class="font-title text-title-md text-light-primary">{{ Str::limit($item->title, 70) }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
