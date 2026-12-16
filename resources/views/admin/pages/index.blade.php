@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Halaman Statis (Sambutan & Visi-Misi)</h1>

    <form action="{{ route('admin.pages.index') }}" method="GET" class="mb-4 flex gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul halaman..." class="w-full max-w-sm border rounded p-2">
        <button type="submit" class="bg-slate-700 text-white px-4 py-2 rounded">Cari</button>
    </form>

    <table class="w-full bg-white shadow rounded overflow-hidden">
        <thead>
            <tr class="bg-gray-200 text-left">
                <th class="p-3">Judul</th>
                <th class="p-3">Slug</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pages as $page)
                <tr class="border-b">
                    <td class="p-3">{{ $page->title }}</td>
                    <td class="p-3 font-mono text-sm">{{ $page->slug }}</td>
                    <td class="p-3">
                        <a href="{{ route('admin.pages.edit', $page->id) }}" class="text-blue-600">Edit</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="p-4 text-center text-gray-500">Data tidak ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $pages->links() }}</div>
</div>
@endsection
