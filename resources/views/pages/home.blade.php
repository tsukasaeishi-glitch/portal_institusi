@extends('layouts.public')

@section('title', 'Beranda — Institut Negeri Grifin')

@section('content')
    {{-- Hero Slider (Alpine.js) --}}
    <section
        aria-label="Sorotan Utama"
        x-data="{
            active: 0,
            total: {{ count($slides) }},
            next() { this.active = (this.active + 1) % this.total; },
            prev() { this.active = (this.active - 1 + this.total) % this.total; },
            goTo(index) { this.active = index; }
        }"
        class="relative bg-light-primary-container overflow-hidden"
    >
        <div class="relative min-h-[460px] md:min-h-[520px] flex items-center">
            @foreach ($slides as $index => $slide)
                <div
                    x-show="active === {{ $index }}"
                    @if ($index > 0) x-cloak @endif
                    x-transition:enter="transition ease-surface-enter duration-surface-enter"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-surface-exit duration-surface-exit"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="absolute inset-0"
                >
                    <img
                        src="{{ $slide['image'] }}"
                        alt="{{ $slide['alt'] }}"
                        class="w-full h-full object-cover"
                    >
                    <div class="absolute inset-0 bg-gradient-to-r from-light-primary/95 via-light-primary/85 to-light-primary/45"></div>
                </div>
            @endforeach

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin pt-12 pb-24 md:py-section w-full">
                @foreach ($slides as $index => $slide)
                    <div
                        x-show="active === {{ $index }}"
                        @if ($index > 0) x-cloak @endif
                        class="max-w-2xl flex flex-col gap-gutter-md"
                    >
                        <span class="self-start inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-md">
                            {{ $slide['badge'] }}
                        </span>
                        <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance">
                            {{ $slide['title'] }}
                        </h1>
                        <p class="font-body text-body-md md:text-body-lg text-light-on-primary-container text-pretty">
                            {{ $slide['description'] }}
                        </p>
                        <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-sm">
                            <a
                                href="{{ route($slide['primary_route']) }}"
                                class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-lg bg-gold-accent text-on-gold-accent font-label text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change"
                            >
                                {{ $slide['primary_label'] }}
                            </a>
                            <a
                                href="{{ route($slide['secondary_route']) }}"
                                class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-lg border border-light-on-primary-container text-light-on-primary font-label text-label-lg hover:bg-light-primary transition-colors duration-state-change"
                            >
                                {{ $slide['secondary_label'] }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Slider Controls --}}
            <div class="absolute bottom-5 left-0 right-0 z-10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin flex items-center justify-between">
                    <div class="flex items-center gap-gutter-sm" role="tablist" aria-label="Pilih slide hero">
                        @foreach ($slides as $index => $slide)
                            <button
                                type="button"
                                @click="goTo({{ $index }})"
                                aria-label="Slide {{ $index + 1 }}"
                                :aria-selected="(active === {{ $index }}).toString()"
                                :class="active === {{ $index }}
                                    ? 'w-8 h-2.5 rounded-full bg-gold-accent transition-all duration-state-change'
                                    : 'w-2.5 h-2.5 rounded-full bg-light-on-primary-container opacity-60 hover:opacity-100 transition-all duration-state-change'"
                            ></button>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-gutter-sm">
                        <button
                            type="button"
                            @click="prev()"
                            aria-label="Slide sebelumnya"
                            class="inline-flex items-center justify-center w-10 h-10 rounded-lg border border-light-on-primary-container bg-light-primary/80 text-light-on-primary hover:bg-light-primary transition-colors duration-state-change"
                        >
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_left</span>
                        </button>
                        <button
                            type="button"
                            @click="next()"
                            aria-label="Slide berikutnya"
                            class="inline-flex items-center justify-center w-10 h-10 rounded-lg border border-light-on-primary-container bg-light-primary/80 text-light-on-primary hover:bg-light-primary transition-colors duration-state-change"
                        >
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_right</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Sambutan Pimpinan --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin py-12 lg:py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-4">
                <div class="relative rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                    <img
                        src="{{ $leadership['image'] }}"
                        alt="{{ $leadership['name'] }}, {{ $leadership['role'] }}"
                        class="w-full aspect-[3/4] object-cover"
                    >
                    <div class="p-gutter-md bg-light-primary text-light-on-primary">
                        <p class="font-title text-title-md text-light-on-primary">{{ $leadership['name'] }}</p>
                        <p class="font-body text-body-sm text-gold-accent">{{ $leadership['role'] }}</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                <x-section-title
                    eyebrow="Sambutan Pimpinan"
                    :title="$leadership['headline']"
                />

                @foreach ($leadership['paragraphs'] as $paragraph)
                    <p @class([
                        'font-body text-pretty',
                        'text-body-lg text-light-on-surface' => $loop->first,
                        'text-body-md text-light-on-surface-variant' => ! $loop->first,
                    ])>
                        {{ $paragraph }}
                    </p>
                @endforeach

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md pt-gutter-md border-t border-light-outline-variant">
                    @foreach ($leadership['stats'] as $stat)
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $stat['value'] }}</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $stat['label'] }}</span>
                        </div>
                    @endforeach
                </div>

                <div>
                    <a href="{{ route('portal.profile') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                        Profil &amp; Visi-Misi Institusi →
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Berita Terkini & Pengumuman --}}
    <section id="pengumuman" class="bg-light-surface-container-low border-y border-light-outline-variant py-12 lg:py-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin flex flex-col gap-gutter-xl">
            <x-section-title
                eyebrow="Informasi Kampus"
                title="Berita Terkini & Pengumuman Resmi"
                action-label="Lihat Semua Berita →"
                :action-href="route('portal.news.index')"
            />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
                <div class="lg:col-span-8 grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                    @foreach ($news as $item)
                        <x-news-card :article="$item" />
                    @endforeach
                </div>

                <aside class="lg:col-span-4 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex items-center justify-between pb-gutter-sm border-b border-light-outline-variant">
                        <h3 class="font-title text-title-lg text-light-primary">Pengumuman Akademik</h3>
                        <span class="material-symbols-outlined text-title-lg text-light-secondary" aria-hidden="true">campaign</span>
                    </div>
                    <ul class="divide-y divide-light-outline-variant flex flex-col">
                        @foreach ($announcements as $announcement)
                            <li class="py-3 first:pt-0 last:pb-0">
                                <a href="{{ route('portal.news.show', $announcement['slug']) }}" class="group flex flex-col gap-1">
                                    <span class="font-mono text-mono-md text-light-secondary tabular-nums">{{ $announcement['date'] }}</span>
                                    <span class="font-title text-title-md text-light-on-surface group-hover:text-light-primary transition-colors duration-state-change">
                                        {{ $announcement['title'] }}
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </aside>
            </div>
        </div>
    </section>

    {{-- Program Studi Unggulan --}}
    <section id="program-studi" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin py-12 lg:py-section flex flex-col gap-gutter-xl">
        <x-section-title
            eyebrow="Pendidikan Tinggi"
            title="Program Studi Unggulan"
            action-label="Lihat Semua Program Studi →"
            :action-href="route('portal.programs')"
        />

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
            @foreach ($programs as $program)
                <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full">
                    <div class="flex flex-col gap-gutter-sm">
                        <header class="flex flex-col gap-gutter-xs">
                            <h3 class="font-title text-title-lg text-light-primary">{{ $program['name'] }}</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $program['faculty'] }}</p>
                        </header>
                        <p class="font-body text-body-md text-light-on-surface">{{ $program['description'] }}</p>
                    </div>
                    <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
                        <span class="font-label text-label-md text-light-secondary">{{ $program['accreditation'] }}</span>
                        <a href="{{ route('portal.programs') }}" class="font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                            Kurikulum →
                        </a>
                    </footer>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Fasilitas Kampus --}}
    <section id="fasilitas" class="bg-light-surface-container-low border-y border-light-outline-variant py-12 lg:py-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin flex flex-col gap-gutter-xl">
            <x-section-title
                eyebrow="Sarana & Prasarana"
                title="Fasilitas Pendukung Akademik"
                action-label="Jelajahi Semua Fasilitas →"
                :action-href="route('portal.facilities')"
            />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
                <div class="lg:col-span-6">
                    <img
                        src="{{ asset('images/facility_library.jpg') }}"
                        alt="Interior Perpustakaan Pusat Institut Negeri Grifin"
                        class="w-full aspect-[4/3] object-cover rounded-md border border-light-outline-variant"
                    >
                </div>
                <div class="lg:col-span-6 grid grid-cols-1 gap-gutter-md">
                    @foreach ($facilities as $facility)
                        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm flex items-start gap-gutter-md">
                            <span class="material-symbols-outlined text-headline-md text-light-primary shrink-0" aria-hidden="true">{{ $facility['icon'] }}</span>
                            <div class="flex flex-col gap-1">
                                <h3 class="font-title text-title-lg text-light-primary">{{ $facility['name'] }}</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility['description'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Testimoni --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin py-12 lg:py-section flex flex-col gap-gutter-xl">
        <x-section-title
            eyebrow="Suara Sivitas & Alumni"
            title="Pengalaman Belajar di Institut Negeri Grifin"
        />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-xl items-stretch">
            @foreach ($testimonials as $testimonial)
                <blockquote class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg md:p-gutter-xl flex flex-col justify-between gap-gutter-lg h-full">
                    <p class="font-body text-body-lg text-light-on-surface text-pretty">
                        “{{ $testimonial['quote'] }}”
                    </p>
                    <footer class="flex items-center gap-gutter-md pt-gutter-md border-t border-light-outline-variant">
                        <div @class([
                            'w-11 h-11 rounded-full flex items-center justify-center font-label text-label-lg shrink-0',
                            'bg-light-primary text-light-on-primary' => $testimonial['avatar_variant'] === 'primary',
                            'bg-gold-accent text-on-gold-accent' => $testimonial['avatar_variant'] === 'gold',
                        ])>
                            {{ $testimonial['initials'] }}
                        </div>
                        <div class="flex flex-col">
                            <cite class="not-italic font-title text-title-md text-light-primary">{{ $testimonial['name'] }}</cite>
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $testimonial['role'] }}</span>
                        </div>
                    </footer>
                </blockquote>
            @endforeach
        </div>
    </section>
@endsection
