@extends('layouts.admin')

@section('title', 'Ubah Halaman Statis')
@section('eyebrow', 'Panel Administrasi • Konten Institusi')

@php
    use App\Support\Media;
    $currentImage = Media::url($page->image);
@endphp

@section('actions')
    <a href="{{ route('admin.pages.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form action="{{ route('admin.pages.update', $page->id) }}" method="POST" enctype="multipart/form-data" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md max-w-3xl">
        @csrf
        @method('PUT')

        <header class="pb-gutter-sm border-b border-light-outline-variant">
            <h2 class="font-title text-headline-sm text-light-primary">Ubah Halaman: {{ $page->title }}</h2>
            <span class="font-mono text-mono-md text-light-on-surface-variant">{{ $page->slug }}</span>
        </header>

        <x-admin.input name="title" label="Judul Halaman" :value="$page->title" required placeholder="Masukkan judul halaman..." />

        <x-admin.textarea name="content" label="Konten" :value="$page->content" :rows="12" required help="Pisahkan paragraf dengan baris baru. Pada halaman visi-misi, paragraf pertama menjadi visi dan paragraf berikutnya menjadi daftar misi." />

        <div class="flex flex-col gap-gutter-sm">
            @if ($currentImage)
                <div class="flex items-center gap-gutter-md">
                    <img src="{{ $currentImage }}" alt="{{ $page->title }}" class="w-24 h-16 object-cover rounded border border-light-outline-variant">
                    <span class="font-body text-body-sm text-light-on-surface-variant">Gambar saat ini</span>
                </div>
            @endif

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface">Gambar Baru (Opsional)</span>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 text-body-md text-light-on-surface file:mr-3 file:rounded file:border-0 file:bg-light-surface-container file:px-3 file:py-1.5 file:font-label file:text-label-md file:text-light-primary">
                <span class="font-body text-body-sm text-light-on-surface-variant">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</span>
            </label>
        </div>

        <footer class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
            <a href="{{ route('admin.pages.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>Perbarui Halaman</span>
            </button>
        </footer>
    </form>
@endsection
