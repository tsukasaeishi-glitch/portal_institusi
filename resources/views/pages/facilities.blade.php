@extends('layouts.public')

@section('title', 'Fasilitas Kampus — Institut Negeri Grifin')

@section('content')
    <section class="bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin py-gutter-xl flex flex-col gap-gutter-md">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-sm text-body-sm text-light-on-surface-variant">
                <a href="{{ route('portal.home') }}" class="hover:text-light-primary">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-light-primary font-bold">Fasilitas Kampus</span>
            </nav>

            <x-section-title
                eyebrow="Sarana & Prasarana"
                title="Fasilitas Pendukung Akademik & Riset"
                description="Infrastruktur pembelajaran modern, laboratorium riset terpadu, dan ruang kolaborasi mahasiswa di seluruh kawasan Institut Negeri Grifin."
                heading-tag="h1"
            />
        </div>
    </section>

    @php $featured = $facilities[0] ?? null; @endphp
    @if ($featured)
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin pt-12 lg:pt-section">
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden grid grid-cols-1 lg:grid-cols-12 items-center">
                <div class="lg:col-span-6 h-full">
                    <img
                        src="{{ $featured['image'] }}"
                        alt="{{ $featured['name'] }}"
                        class="w-full h-64 lg:h-full max-h-[380px] object-cover"
                    >
                </div>
                <div class="lg:col-span-6 p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-md">
                    <span class="self-start inline-flex items-center px-3 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-md">
                        Fasilitas Unggulan
                    </span>
                    <h2 class="font-headline text-headline-md md:text-headline-lg text-light-primary">{{ $featured['name'] }}</h2>
                    <p class="font-body text-body-md text-light-on-surface">{{ $featured['description'] }}</p>
                    <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-col gap-1">
                        <span class="font-body text-body-sm text-light-on-surface-variant">Lokasi: {{ $featured['location'] }}</span>
                        <span class="font-mono text-mono-md text-light-secondary">{{ $featured['hours'] }}</span>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin py-12 lg:py-section flex flex-col gap-gutter-xl">
        <x-section-title
            eyebrow="Direktori Sarana"
            title="Seluruh Fasilitas Kampus"
        />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
            @foreach ($facilities as $facility)
                <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col">
                    <img
                        src="{{ $facility['image'] }}"
                        alt="{{ $facility['name'] }}"
                        class="w-full h-44 object-cover"
                    >
                    <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1 justify-between">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-start gap-gutter-sm">
                                <span class="material-symbols-outlined text-headline-md text-light-primary shrink-0" aria-hidden="true">{{ $facility['icon'] }}</span>
                                <div class="flex flex-col gap-gutter-xs">
                                    <h3 class="font-title text-title-lg text-light-primary">{{ $facility['name'] }}</h3>
                                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $facility['location'] }}</p>
                                </div>
                            </div>
                            <p class="font-body text-body-md text-light-on-surface">{{ $facility['description'] }}</p>
                        </div>
                        <div class="pt-gutter-sm border-t border-light-outline-variant">
                            <span class="font-mono text-mono-md text-light-secondary">{{ $facility['hours'] }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
