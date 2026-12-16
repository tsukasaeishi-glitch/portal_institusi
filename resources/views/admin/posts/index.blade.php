@extends('layouts.admin')

@section('content')
<div class="p-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <h1 class="text-2xl font-bold">Kelola Berita & Pengumuman</h1>
        <a href="{{ route('admin.posts.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah Berita</a>
    </div>

    <form action="{{ route('admin.posts.index') }}" method="GET" class="mb-4 flex gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau isi..." class="w-full max-w-sm border rounded p-2">
        <button type="submit" class="bg-slate-700 text-white px-4 py-2 rounded">Cari</button>
    </form>

    <table class="w-full bg-white shadow rounded overflow-hidden">
        <thead>
            <tr class="bg-gray-200 text-left">
                <th class="p-3">Judul</th>
                <th class="p-3">Tipe</th>
                <th class="p-3">Terbit</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
                <tr class="border-b">
                    <td class="p-3">{{ $post->title }}</td>
                    <td class="p-3">{{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita' }}</td>
                    <td class="p-3">{{ optional($post->published_at)->format('d/m/Y') ?? '-' }}</td>
                    <td class="p-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.posts.edit', $post->id) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Hapus berita ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="p-4 text-center text-gray-500">Data tidak ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $posts->links() }}</div>
</div>
@endsection
