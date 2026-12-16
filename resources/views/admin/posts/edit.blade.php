@extends('layouts.admin')

@section('title', 'Ubah Berita')
@section('eyebrow', 'Panel Administrasi • Redaksi Portal')

@php
    use App\Support\Media;
    $currentImage = Media::url($post->image);
@endphp

@section('actions')
    <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md max-w-3xl">
        @csrf
        @method('PUT')

        <header class="pb-gutter-sm border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <div class="flex flex-col">
                <h2 class="font-title text-headline-sm text-light-primary">Ubah Berita</h2>
                <span class="font-mono text-mono-md text-light-on-surface-variant">{{ $post->slug }}</span>
            </div>
            <a href="{{ route('portal.news.show', $post->slug) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 font-label text-label-md text-light-secondary hover:underline">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                Lihat di portal
            </a>
        </header>

        <x-admin.input name="title" label="Judul Berita" :value="$post->title" required placeholder="Masukkan judul berita resmi..." />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface">Tipe Konten <span class="text-light-error" aria-hidden="true">*</span></span>
                <select name="type" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    <option value="news" @selected(old('type', $post->type) === 'news')>Berita</option>
                    <option value="announcement" @selected(old('type', $post->type) === 'announcement')>Pengumuman</option>
                </select>
            </label>

            <x-admin.input name="published_at" label="Tanggal Terbit" type="date" :value="old('published_at', $post->published_at?->format('Y-m-d'))" />
        </div>

        <x-admin.textarea name="content" label="Isi Berita" :value="$post->content" :rows="10" required placeholder="Tulis isi lengkap berita..." />

        <div class="flex flex-col gap-gutter-sm">
            @if ($currentImage)
                <div class="flex items-center gap-gutter-md">
                    <img src="{{ $currentImage }}" alt="{{ $post->title }}" class="w-24 h-16 object-cover rounded border border-light-outline-variant">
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
            <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>Perbarui Berita</span>
            </button>
        </footer>
    </form>
@endsection
