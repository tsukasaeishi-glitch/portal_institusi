@extends('layouts.admin')

@section('content')
<div class="p-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <h1 class="text-2xl font-bold">Kelola Testimoni</h1>
        <a href="{{ route('admin.testimonials.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah Testimoni</a>
    </div>

    <form action="{{ route('admin.testimonials.index') }}" method="GET" class="mb-4 flex gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama pemberi testimoni..." class="w-full max-w-sm border rounded p-2">
        <button type="submit" class="bg-slate-700 text-white px-4 py-2 rounded">Cari</button>
    </form>

    <table class="w-full bg-white shadow rounded overflow-hidden">
        <thead>
            <tr class="bg-gray-200 text-left">
                <th class="p-3">Nama</th>
                <th class="p-3">Jabatan</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($testimonials as $t)
                <tr class="border-b">
                    <td class="p-3">{{ $t->name }}</td>
                    <td class="p-3">{{ $t->position }}</td>
                    <td class="p-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.testimonials.edit', $t->id) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('admin.testimonials.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Hapus data?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="p-4 text-center text-gray-500">Data tidak ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $testimonials->links() }}</div>
</div>
@endsection
