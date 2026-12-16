@extends('layouts.admin')

@section('title', 'Tambah Tautan Sistem Informasi')
@section('eyebrow', 'Panel Administrasi • Navigasi Portal')

@section('actions')
    <a href="{{ route('admin.site-links.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form action="{{ route('admin.site-links.store') }}" method="POST" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md max-w-3xl">
        @csrf

        <header class="pb-gutter-sm border-b border-light-outline-variant">
            <h2 class="font-title text-headline-sm text-light-primary">Form Tautan Baru</h2>
        </header>

        <x-admin.input name="label" label="Label" :value="old('label')" required placeholder="Contoh: SIAKAD" />
        <x-admin.input name="url" label="URL" type="url" :value="old('url')" required placeholder="https://..." />
        <x-admin.input name="order" label="Urutan" type="number" :value="old('order', 1)" placeholder="1" />

        <footer class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
            <a href="{{ route('admin.site-links.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>Simpan Tautan</span>
            </button>
        </footer>
    </form>
@endsection
