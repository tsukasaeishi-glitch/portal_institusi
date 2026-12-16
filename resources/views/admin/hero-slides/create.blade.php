@extends('layouts.admin')

@section('title', 'Tambah Hero Slide')
@section('eyebrow', 'Panel Administrasi • Beranda Publik')

@section('actions')
    <a href="{{ route('admin.hero-slides.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form action="{{ route('admin.hero-slides.store') }}" method="POST" enctype="multipart/form-data" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md max-w-3xl">
        @csrf

        <header class="pb-gutter-sm border-b border-light-outline-variant">
            <h2 class="font-title text-headline-sm text-light-primary">Form Hero Slide Baru</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant">Slide tampil pada sorotan utama halaman beranda portal publik.</p>
        </header>

        <x-admin.input name="title" label="Judul Slide" :value="old('title')" required placeholder="Masukkan judul slide..." />
        <x-admin.input name="subtitle" label="Subjudul" :value="old('subtitle')" placeholder="Deskripsi singkat slide..." />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
            <x-admin.input name="order" label="Urutan" type="number" :value="old('order', 1)" placeholder="1" />
            <x-admin.input name="link" label="Tautan Tombol (Opsional)" :value="old('link')" placeholder="https://... atau /program-studi" />
        </div>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface">Gambar Slide <span class="text-light-error" aria-hidden="true">*</span></span>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 text-body-md text-light-on-surface file:mr-3 file:rounded file:border-0 file:bg-light-surface-container file:px-3 file:py-1.5 file:font-label file:text-label-md file:text-light-primary">
            <span class="font-body text-body-sm text-light-on-surface-variant">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</span>
        </label>

        <footer class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
            <a href="{{ route('admin.hero-slides.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>Simpan Slide</span>
            </button>
        </footer>
    </form>
@endsection
