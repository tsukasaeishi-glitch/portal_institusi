@extends('layouts.admin')

@section('title', 'Kelola Testimoni')
@section('eyebrow', 'Panel Administrasi • Suara Sivitas & Alumni')

@section('actions')
    <a href="{{ route('admin.testimonials.create') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add</span>
        <span>Tambah Testimoni</span>
    </a>
@endsection

@section('content')
    <section class="flex flex-col gap-gutter-md">
        <form action="{{ route('admin.testimonials.index') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center gap-gutter-sm">
            <div class="relative flex-1 max-w-md">
                <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3 top-2.5 pointer-events-none" aria-hidden="true">search</span>
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau jabatan pemberi testimoni..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-gutter-md py-2 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            </div>
            <div class="flex items-center gap-gutter-sm">
                <button type="submit" class="px-gutter-md py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('admin.testimonials.index') }}" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary">Reset</a>
                @endif
            </div>
        </form>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[640px]">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Nama</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Jabatan / Program Studi</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($testimonials as $testimonial)
                            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                                <td class="px-gutter-md py-3.5">
                                    <div class="flex flex-col">
                                        <span class="font-body text-body-md text-light-on-surface font-bold">{{ $testimonial->name }}</span>
                                        <span class="font-body text-body-sm text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($testimonial->content, 80) }}</span>
                                    </div>
                                </td>
                                <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant">{{ $testimonial->position ?? '-' }}</td>
                                <td class="px-gutter-md py-3.5">
                                    <div class="flex items-center justify-end gap-gutter-md">
                                        <a href="{{ route('admin.testimonials.edit', $testimonial->id) }}" class="font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">Ubah</a>
                                        <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}" method="POST" onsubmit="return confirm('Hapus testimoni ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-label text-label-lg text-light-error hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-gutter-lg py-10 text-center">
                                    <p class="font-title text-title-md text-light-primary">Data tidak ditemukan</p>
                                    <p class="font-body text-body-sm text-light-on-surface-variant mt-1">{{ $search !== '' ? 'Tidak ada testimoni yang cocok dengan pencarian.' : 'Belum ada testimoni.' }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex items-center justify-between gap-gutter-md flex-wrap">
            <span class="font-body text-body-sm text-light-on-surface-variant">
                Menampilkan {{ $testimonials->firstItem() ?? 0 }}–{{ $testimonials->lastItem() ?? 0 }} dari {{ $testimonials->total() }} testimoni
            </span>
            <div>{{ $testimonials->links() }}</div>
        </div>
    </section>
@endsection
