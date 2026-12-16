@extends('layouts.public')

@section('title', 'Profil Institusi — Institut Negeri Grifin')

@section('content')
    {{-- Header & Breadcrumb --}}
    <section class="bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin py-gutter-xl flex flex-col gap-gutter-md">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-sm text-body-sm text-light-on-surface-variant">
                <a href="{{ route('portal.home') }}" class="hover:text-light-primary">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-light-primary font-bold">Profil Institusi</span>
            </nav>

            <x-section-title
                eyebrow="Tentang Kami"
                title="Profil, Visi, dan Misi Institut Negeri Grifin"
                description="Mengenal sejarah, arah pengembangan akademik, serta komitmen tata kelola riset dan pengabdian masyarakat Institut Negeri Grifin."
                heading-tag="h1"
            />
        </div>
    </section>

    {{-- Sejarah & Sambutan Pimpinan --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin py-12 lg:py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-4">
                <div class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                    <img
                        src="{{ $leadership['image'] }}"
                        alt="{{ $leadership['name'] }}, {{ $leadership['role'] }}"
                        class="w-full aspect-[3/4] object-cover"
                    >
                    <div class="p-gutter-md bg-light-primary text-light-on-primary">
                        <p class="font-title text-title-md">{{ $leadership['name'] }}</p>
                        <p class="font-body text-body-sm text-gold-accent">{{ $leadership['role'] }}</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-md">
                    <x-section-title
                        eyebrow="Sejarah Singkat"
                        :title="$leadership['headline']"
                    />

                    @foreach ($profile['history'] as $paragraph)
                        <p class="font-body text-body-lg text-light-on-surface text-pretty">{{ $paragraph }}</p>
                    @endforeach

                    @foreach ($leadership['paragraphs'] as $paragraph)
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md pt-gutter-md border-t border-light-outline-variant">
                    @foreach ($leadership['stats'] as $stat)
                        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                            <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $stat['value'] }}</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $stat['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="bg-light-surface-container-low border-y border-light-outline-variant py-12 lg:py-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin flex flex-col gap-gutter-xl">
            <x-section-title
                eyebrow="Arah Strategis"
                title="Visi dan Misi Institusi"
            />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <div class="lg:col-span-5 bg-light-surface-container-lowest border border-light-outline-variant border-l-4 border-l-gold-accent rounded-md p-gutter-xl flex flex-col gap-gutter-sm">
                    <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">Visi 2035</span>
                    <p class="font-headline text-headline-md text-light-primary text-pretty">
                        “{{ $profile['vision'] }}”
                    </p>
                </div>

                <div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-xl flex flex-col gap-gutter-md">
                    <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">Misi Utama</span>
                    <ol class="flex flex-col divide-y divide-light-outline-variant">
                        @foreach ($profile['missions'] as $index => $mission)
                            <li class="py-3 first:pt-0 last:pb-0 flex items-start gap-gutter-md">
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-light-primary text-light-on-primary font-mono text-mono-md shrink-0">
                                    0{{ $index + 1 }}
                                </span>
                                <p class="font-body text-body-md text-light-on-surface">{{ $mission }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>

    {{-- Tonggak Sejarah --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin py-12 lg:py-section flex flex-col gap-gutter-xl">
        <x-section-title
            eyebrow="Perjalanan Kampus"
            title="Tonggak Sejarah Institut Negeri Grifin"
        />

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
            @foreach ($profile['milestones'] as $milestone)
                <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-xs">
                    <span class="font-mono text-mono-md text-light-secondary tabular-nums">{{ $milestone['year'] }}</span>
                    <h3 class="font-title text-title-lg text-light-primary">{{ $milestone['title'] }}</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $milestone['desc'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection
