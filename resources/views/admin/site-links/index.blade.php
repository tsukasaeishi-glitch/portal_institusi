@extends('layouts.admin')

@section('content')
<div class="p-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <h1 class="text-2xl font-bold">Kelola Tautan Sistem Informasi</h1>
        <a href="{{ route('admin.site-links.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah Tautan</a>
    </div>

    <form action="{{ route('admin.site-links.index') }}" method="GET" class="mb-4 flex gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari label atau URL..." class="w-full max-w-sm border rounded p-2">
        <button type="submit" class="bg-slate-700 text-white px-4 py-2 rounded">Cari</button>
    </form>

    <table class="w-full bg-white shadow rounded overflow-hidden">
        <thead>
            <tr class="bg-gray-200 text-left">
                <th class="p-3">Label</th>
                <th class="p-3">URL</th>
                <th class="p-3">Urutan</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($siteLinks as $link)
                <tr class="border-b">
                    <td class="p-3">{{ $link->label }}</td>
                    <td class="p-3">{{ $link->url }}</td>
                    <td class="p-3">{{ $link->order }}</td>
                    <td class="p-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.site-links.edit', $link->id) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('admin.site-links.destroy', $link->id) }}" method="POST" onsubmit="return confirm('Hapus tautan?')">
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

    <div class="mt-4">{{ $siteLinks->links() }}</div>
</div>
@endsection
