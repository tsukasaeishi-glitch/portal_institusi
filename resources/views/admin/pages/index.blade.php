@extends('layouts.admin')

@section('title', 'Halaman Statis')
@section('eyebrow', 'Panel Administrasi • Konten Institusi')

@section('content')
    <section class="flex flex-col gap-gutter-md">
        <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">
            Halaman statis dipakai untuk konten profil institusi (sambutan pimpinan dan visi-misi). Slug halaman bersifat tetap agar rute konten publik stabil.
        </div>

        <form action="{{ route('admin.pages.index') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center gap-gutter-sm">
            <div class="relative flex-1 max-w-md">
                <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3 top-2.5 pointer-events-none" aria-hidden="true">search</span>
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul halaman..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-gutter-md py-2 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            </div>
            <div class="flex items-center gap-gutter-sm">
                <button type="submit" class="px-gutter-md py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('admin.pages.index') }}" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary">Reset</a>
                @endif
            </div>
        </form>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[640px]">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Judul</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Slug</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($pages as $page)
                            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                                <td class="px-gutter-md py-3.5 font-body text-body-md font-bold text-light-on-surface">{{ $page->title }}</td>
                                <td class="px-gutter-md py-3.5 font-mono text-mono-md text-light-on-surface-variant">{{ $page->slug }}</td>
                                <td class="px-gutter-md py-3.5 text-right">
                                    <a href="{{ route('admin.pages.edit', $page->id) }}" class="font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">Ubah</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-gutter-lg py-10 text-center">
                                    <p class="font-title text-title-md text-light-primary">Data tidak ditemukan</p>
                                    <p class="font-body text-body-sm text-light-on-surface-variant mt-1">{{ $search !== '' ? 'Tidak ada halaman yang cocok dengan pencarian.' : 'Belum ada halaman statis.' }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex items-center justify-between gap-gutter-md flex-wrap">
            <span class="font-body text-body-sm text-light-on-surface-variant">
                Menampilkan {{ $pages->firstItem() ?? 0 }}–{{ $pages->lastItem() ?? 0 }} dari {{ $pages->total() }} halaman
            </span>
            <div>{{ $pages->links() }}</div>
        </div>
    </section>
@endsection
