@extends('layouts.admin')

@section('title', 'Ubah Pengguna')
@section('eyebrow', 'Panel Administrasi • Manajemen Akses')

@section('actions')
    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md max-w-3xl">
        @csrf
        @method('PUT')

        <header class="pb-gutter-sm border-b border-light-outline-variant">
            <h2 class="font-title text-headline-sm text-light-primary">Ubah Pengguna</h2>
        </header>

        <x-admin.input name="name" label="Nama" :value="$user->name" required />
        <x-admin.input name="email" label="Email" type="email" :value="$user->email" required />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
            <x-admin.input name="password" label="Kata Sandi Baru (Opsional)" type="password" placeholder="Kosongkan jika tidak diubah" help="Minimal 8 karakter bila diisi." />

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface">Peran <span class="text-light-error" aria-hidden="true">*</span></span>
                <select name="role" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                </select>
            </label>
        </div>

        <footer class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>Perbarui Pengguna</span>
            </button>
        </footer>
    </form>
@endsection
