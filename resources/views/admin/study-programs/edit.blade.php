@extends('layouts.admin')

@section('title', 'Ubah Program Studi')
@section('eyebrow', 'Panel Administrasi • Akademik')

@php
    use App\Support\Media;
    $currentImage = Media::url($studyProgram->image);
@endphp

@section('actions')
    <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form action="{{ route('admin.study-programs.update', $studyProgram->id) }}" method="POST" enctype="multipart/form-data" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md max-w-3xl">
        @csrf
        @method('PUT')

        <header class="pb-gutter-sm border-b border-light-outline-variant">
            <h2 class="font-title text-headline-sm text-light-primary">Ubah Program Studi</h2>
            <span class="font-mono text-mono-md text-light-on-surface-variant">{{ $studyProgram->slug }}</span>
        </header>

        <x-admin.input name="name" label="Nama Program Studi" :value="$studyProgram->name" required />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
            <x-admin.input name="degree" label="Jenjang" :value="$studyProgram->degree" placeholder="S1 / S2 / D3" />
            <x-admin.input name="accreditation" label="Akreditasi" :value="$studyProgram->accreditation" placeholder="Unggul / A / B" />
        </div>

        <x-admin.textarea name="description" label="Deskripsi" :value="$studyProgram->description" :rows="6" required />

        <div class="flex flex-col gap-gutter-sm">
            @if ($currentImage)
                <div class="flex items-center gap-gutter-md">
                    <img src="{{ $currentImage }}" alt="{{ $studyProgram->name }}" class="w-24 h-16 object-cover rounded border border-light-outline-variant">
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
            <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>Perbarui Program Studi</span>
            </button>
        </footer>
    </form>
@endsection
