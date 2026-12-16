@extends('layouts.admin')

@section('title', 'Ubah Hero Slide')
@section('eyebrow', 'Panel Administrasi • Beranda Publik')

@php
    use App\Support\Media;
    $currentImage = Media::url($heroSlide->image);
@endphp

@section('actions')
    <a href="{{ route('admin.hero-slides.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form action="{{ route('admin.hero-slides.update', $heroSlide->id) }}" method="POST" enctype="multipart/form-data" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md max-w-3xl">
        @csrf
        @method('PUT')

        <header class="pb-gutter-sm border-b border-light-outline-variant">
            <h2 class="font-title text-headline-sm text-light-primary">Ubah Hero Slide</h2>
        </header>

        <x-admin.input name="title" label="Judul Slide" :value="$heroSlide->title" required />
        <x-admin.input name="subtitle" label="Subjudul" :value="$heroSlide->subtitle" />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
            <x-admin.input name="order" label="Urutan" type="number" :value="$heroSlide->order" />
            <x-admin.input name="link" label="Tautan Tombol (Opsional)" :value="$heroSlide->link" />
        </div>

        <div class="flex flex-col gap-gutter-sm">
            @if ($currentImage)
                <div class="flex items-center gap-gutter-md">
                    <img src="{{ $currentImage }}" alt="{{ $heroSlide->title }}" class="w-32 h-16 object-cover rounded border border-light-outline-variant">
                    <span class="font-body text-body-sm text-light-on-surface-variant">Gambar saat ini</span>
                </div>
            @endif

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface">Gambar Baru (Opsional)</span>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 text-body-md text-light-on-surface file:mr-3 file:rounded file:border-0 file:bg-light-surface-container file:px-3 file:py-1.5 file:font-label file:text-label-md file:text-light-primary">
                <span class="font-body text-body-sm text-light-on-surface-variant">Mengunggah gambar baru akan menghapus gambar lama.</span>
            </label>
        </div>

        <footer class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
            <a href="{{ route('admin.hero-slides.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>Perbarui Slide</span>
            </button>
        </footer>
    </form>
@endsection
