@extends('layouts.public')

@section('title', 'Fasilitas Kampus — Institut Negeri Grifin')

@php
    use App\Support\Media;
    use Illuminate\Support\Str;

    $featured = $facilities->first();
@endphp

@section('content')
    <section class="bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin py-gutter-xl flex flex-col gap-gutter-md">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-sm text-body-sm text-light-on-surface-variant">
                <a href="{{ route('portal.home') }}" class="hover:text-light-primary">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-light-primary font-bold">Fasilitas Kampus</span>
            </nav>

            <x-section-title
                eyebrow="Sarana &amp; Prasarana"
                title="Fasilitas Pendukung Akademik &amp; Riset"
                description="Infrastruktur pembelajaran dan ruang kolaborasi mahasiswa di kawasan Institut Negeri Grifin."
                heading-tag="h1"
            />
        </div>
    </section>

    @if ($featured)
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-page-margin pt-12 lg:pt-section">
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden grid grid-cols-1 lg:grid-cols-12 items-center">
                <div class="lg:col-span-6 h-full">
                    @if ($featured->image)
                        <img
                            src="{{ Media::url($featured->image) }}"
                            alt="{{ $featured->name }}"
                            class="w-full h-64 lg:h-full max-h-[380px] object-cover"
                        >
                    @endif
                </div>
                <div class="lg:col-span-6 p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-md">
                    <span class="self-start inline-flex items-center px-3 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-md">
                        Fasilitas Unggulan
                    </span>
                    <h2 class="font-headline text-headline-md md:text-headline-lg text-light-primary">{{ $featured->name }}</h2>
                    <p class="font-body text-body-md text-light-on-surface">{{ $featured->description }}</p>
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
            @forelse ($facilities as $facility)
                <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col">
                    @if ($facility->image)
                        <img
                            src="{{ Media::url($facility->image) }}"
                            alt="{{ $facility->name }}"
                            class="w-full h-44 object-cover"
                        >
                    @endif
                    <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1 justify-between">
                        <div class="flex flex-col gap-gutter-sm">
                            <h3 class="font-title text-title-lg text-light-primary">{{ $facility->name }}</h3>
                            <p class="font-body text-body-md text-light-on-surface">{{ Str::limit($facility->description, 200) }}</p>
                        </div>
                    </div>
                </article>
            @empty
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada data fasilitas.</p>
            @endforelse
        </div>

        <div>{{ $facilities->links() }}</div>
    </section>
@endsection
