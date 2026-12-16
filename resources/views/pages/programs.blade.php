@extends('layouts.public')

@section('title', 'Program Studi — Institut Negeri Grifin')

@section('content')
    <section class="bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin py-gutter-xl flex flex-col gap-gutter-md">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-sm text-body-sm text-light-on-surface-variant">
                <a href="{{ route('portal.home') }}" class="hover:text-light-primary">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-light-primary font-bold">Program Studi</span>
            </nav>

            <x-section-title
                eyebrow="Pendidikan Tinggi"
                title="Daftar Program Studi Terakreditasi"
                description="Pilihan program studi sarjana, sarjana terapan, dan pascasarjana yang dirancang selaras dengan kebutuhan riset dan industri."
                heading-tag="h1"
            />
        </div>
    </section>

    <section
        x-data="{ activeLevel: 'Semua' }"
        class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin py-12 lg:py-section flex flex-col gap-gutter-xl"
    >
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter jenjang program studi">
                @foreach (['Semua', 'S1', 'S2', 'D4'] as $level)
                    <button
                        type="button"
                        @click="activeLevel = '{{ $level }}'"
                        :class="activeLevel === '{{ $level }}'
                            ? 'px-4 py-1.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change'
                            : 'px-4 py-1.5 rounded-full bg-light-surface-container text-light-on-surface-variant font-label text-label-lg hover:bg-light-surface-variant transition-colors duration-state-change'"
                    >
                        {{ $level === 'Semua' ? 'Semua Jenjang' : 'Jenjang ' . $level }}
                    </button>
                @endforeach
            </div>
            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">
                {{ count($programs) }} Program Studi Unggulan
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
            @foreach ($programs as $program)
                <article
                    x-show="activeLevel === 'Semua' || activeLevel === '{{ $program['level'] }}'"
                    class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full"
                >
                    <div class="flex flex-col gap-gutter-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-md">
                                {{ $program['level'] }}
                            </span>
                            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">
                                {{ $program['quota'] }}
                            </span>
                        </div>

                        <header class="flex flex-col gap-gutter-xs">
                            <h2 class="font-title text-title-lg text-light-primary">{{ $program['name'] }}</h2>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $program['faculty'] }}</p>
                        </header>

                        <p class="font-body text-body-md text-light-on-surface">{{ $program['description'] }}</p>
                    </div>

                    <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
                        <span class="font-label text-label-md text-light-secondary">Akreditasi {{ $program['accreditation'] }}</span>
                        <a href="{{ route('portal.news.index') }}" class="font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                            Info PMB →
                        </a>
                    </footer>
                </article>
            @endforeach
        </div>
    </section>
@endsection
