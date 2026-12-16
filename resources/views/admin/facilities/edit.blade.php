@extends('layouts.admin')
@section('content')
<div class="p-6 max-w-xl">
    <h1 class="text-2xl font-bold mb-4">Edit Fasilitas</h1>
    <form action="{{ route('admin.facilities.update', $facility->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4 bg-white p-6 shadow rounded">
        @csrf @method('PUT')
        <div>
            <label>Nama Fasilitas</label>
            <input type="text" name="name" value="{{ $facility->name }}" required class="w-full border rounded p-2">
        </div>
        <div>
            <label>Deskripsi</label>
            <textarea name="description" required class="w-full border rounded p-2">{{ $facility->description }}</textarea>
        </div>
        <div>
            <label>Gambar Baru (Opsional)</label>
            <input type="file" name="image" class="w-full border rounded p-2">
        </div>
        <button type="submit" class="bg-blue-600 text-white p-2 rounded">Perbarui</button>
    </form>
</div>
@endsection
