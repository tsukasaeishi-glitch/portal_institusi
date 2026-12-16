@extends('layouts.admin')

@section('title', 'Tambah Program Studi')
@section('eyebrow', 'Panel Administrasi • Akademik')

@section('actions')
    <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form action="{{ route('admin.study-programs.store') }}" method="POST" enctype="multipart/form-data" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md max-w-3xl">
        @csrf

        <header class="pb-gutter-sm border-b border-light-outline-variant">
            <h2 class="font-title text-headline-sm text-light-primary">Form Program Studi Baru</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant">Slug dibuat otomatis dari nama program studi dan dijamin unik.</p>
        </header>

        <x-admin.input name="name" label="Nama Program Studi" :value="old('name')" required placeholder="Contoh: S1 Teknik Informatika" />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
            <x-admin.input name="degree" label="Jenjang" :value="old('degree', 'S1')" placeholder="S1 / S2 / D3" />
            <x-admin.input name="accreditation" label="Akreditasi" :value="old('accreditation', 'Unggul')" placeholder="Unggul / A / B" />
        </div>

        <x-admin.textarea name="description" label="Deskripsi" :value="old('description')" :rows="6" required placeholder="Deskripsi singkat program studi..." />

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface">Gambar Program Studi</span>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 text-body-md text-light-on-surface file:mr-3 file:rounded file:border-0 file:bg-light-surface-container file:px-3 file:py-1.5 file:font-label file:text-label-md file:text-light-primary">
            <span class="font-body text-body-sm text-light-on-surface-variant">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</span>
        </label>

        <footer class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
            <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>Simpan Program Studi</span>
            </button>
        </footer>
    </form>
@endsection
