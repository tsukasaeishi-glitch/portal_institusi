@extends('layouts.public')

@section('title', 'Profil Institusi — Institut Negeri Grifin')

@php
    use App\Support\Media;

    $sambutanParagraphs = $sambutan
        ? array_values(array_filter(preg_split('/\r\n|\r|\n/', trim($sambutan->content))))
        : [];
    $visiParagraphs = $visiMisi
        ? array_values(array_filter(preg_split('/\r\n|\r|\n/', trim($visiMisi->content))))
        : [];
    $vision = $visiParagraphs[0] ?? null;
    $missions = array_slice($visiParagraphs, 1);
@endphp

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
                :title="$visiMisi->title ?? 'Profil Institusi'"
                description="Mengenal arah pengembangan akademik serta komitmen tata kelola institusi."
                heading-tag="h1"
            />
        </div>
    </section>

    {{-- Sambutan Pimpinan --}}
    @if ($sambutan)
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin py-12 lg:py-section">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <div class="lg:col-span-4">
                    <div class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                        @if ($sambutan->image)
                            <img
                                src="{{ Media::url($sambutan->image) }}"
                                alt="{{ $sambutan->title }}"
                                class="w-full aspect-[3/4] object-cover"
                            >
                        @endif
                        <div class="p-gutter-md bg-light-primary text-light-on-primary">
                            <p class="font-title text-title-md">{{ $sambutan->title }}</p>
                            <p class="font-body text-body-sm text-gold-accent">Pimpinan Institusi</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                    <div class="flex flex-col gap-gutter-md">
                        <x-section-title
                            eyebrow="Sambutan"
                            :title="$sambutan->title"
                        />

                        @foreach ($sambutanParagraphs as $paragraph)
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md pt-gutter-md border-t border-light-outline-variant">
                        @foreach ($stats as $stat)
                            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                                <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $stat['value'] }}</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">{{ $stat['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Visi & Misi --}}
    @if ($visiMisi)
        <section class="bg-light-surface-container-low border-y border-light-outline-variant py-12 lg:py-section">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin flex flex-col gap-gutter-xl">
                <x-section-title
                    eyebrow="Arah Strategis"
                    :title="$visiMisi->title"
                />

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                    <div class="lg:col-span-5 bg-light-surface-container-lowest border border-light-outline-variant border-l-4 border-l-gold-accent rounded-md p-gutter-xl flex flex-col gap-gutter-sm">
                        <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">Visi</span>
                        <p class="font-headline text-headline-md text-light-primary text-pretty">
                            @if ($vision)
                                “{{ $vision }}”
                            @else
                                Visi institusi akan ditampilkan di sini setelah diperbarui admin.
                            @endif
                        </p>
                    </div>

                    <div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-xl flex flex-col gap-gutter-md">
                        <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">Misi Utama</span>
                        @if (count($missions) > 0)
                            <ol class="flex flex-col divide-y divide-light-outline-variant">
                                @foreach ($missions as $index => $mission)
                                    <li class="py-3 first:pt-0 last:pb-0 flex items-start gap-gutter-md">
                                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-light-primary text-light-on-primary font-mono text-mono-md shrink-0">
                                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <p class="font-body text-body-md text-light-on-surface">{{ $mission }}</p>
                                    </li>
                                @endforeach
                            </ol>
                        @else
                            <p class="font-body text-body-md text-light-on-surface-variant">
                                Misi institusi akan ditampilkan di sini setelah diperbarui admin.
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
