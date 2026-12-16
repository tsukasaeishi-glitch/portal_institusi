@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('eyebrow', 'Panel Administrasi • Ringkasan Sistem')

@section('actions')
    <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add</span>
        <span>Tambah Berita Baru</span>
    </a>
@endsection

@section('content')
    <section aria-label="Ringkasan konten" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter-lg">
        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
            <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-light-on-surface-variant">Berita &amp; Pengumuman</span>
                <span class="material-symbols-outlined text-title-lg text-light-secondary" aria-hidden="true">newspaper</span>
            </div>
            <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $stats['posts_total'] }}</span>
            <span class="font-body text-body-sm text-light-on-surface-variant">
                {{ $stats['news_total'] }} berita • {{ $stats['announcements_total'] }} pengumuman
            </span>
        </article>

        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
            <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-light-on-surface-variant">Program Studi</span>
                <span class="material-symbols-outlined text-title-lg text-light-secondary" aria-hidden="true">school</span>
            </div>
            <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $stats['programs_total'] }}</span>
            <span class="font-body text-body-sm text-light-on-surface-variant">Jenjang terdaftar di portal</span>
        </article>

        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
            <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-light-on-surface-variant">Fasilitas Kampus</span>
                <span class="material-symbols-outlined text-title-lg text-light-secondary" aria-hidden="true">apartment</span>
            </div>
            <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $stats['facilities_total'] }}</span>
            <span class="font-body text-body-sm text-light-on-surface-variant">Sarana &amp; prasarana</span>
        </article>

        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
            <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-light-on-surface-variant">Testimoni</span>
                <span class="material-symbols-outlined text-title-lg text-light-secondary" aria-hidden="true">format_quote</span>
            </div>
            <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $stats['testimonials_total'] }}</span>
            <span class="font-body text-body-sm text-light-on-surface-variant">Suara sivitas &amp; alumni</span>
        </article>
    </section>

    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden">
        <header class="px-gutter-lg py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <div class="flex flex-col">
                <h2 class="font-title text-title-lg text-light-primary">Berita &amp; Pengumuman Terbaru</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant">5 konten terakhir berdasarkan tanggal terbit.</p>
            </div>
            <a href="{{ route('admin.posts.index') }}" class="font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                Kelola Semua →
            </a>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[640px]">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Judul</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Tipe</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">Penulis</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant text-right">Tanggal Terbit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($latestPosts as $post)
                        <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                            <td class="px-gutter-md py-3.5">
                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="font-body text-body-md font-bold text-light-on-surface hover:text-light-primary">
                                    {{ $post->title }}
                                </a>
                            </td>
                            <td class="px-gutter-md py-3.5">
                                <span @class([
                                    'inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-md',
                                    'bg-light-secondary-container text-light-on-secondary-container' => $post->type === 'announcement',
                                    'bg-light-surface-variant text-light-on-surface-variant' => $post->type !== 'announcement',
                                ])>
                                    {{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita' }}
                                </span>
                            </td>
                            <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant">{{ $post->user->name ?? '-' }}</td>
                            <td class="px-gutter-md py-3.5 text-right font-mono text-mono-md text-light-on-surface-variant tabular-nums">
                                {{ $post->published_at?->translatedFormat('d M Y') ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-gutter-lg py-10 text-center font-body text-body-md text-light-on-surface-variant">
                                Belum ada berita yang diterbitkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
