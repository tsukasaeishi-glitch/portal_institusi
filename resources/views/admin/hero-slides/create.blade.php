@extends('layouts.admin')
@section('content')
<div class="p-6 max-w-xl">
    <h1 class="text-2xl font-bold mb-4">Tambah Slide</h1>
    <form action="{{ route('admin.hero-slides.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4 bg-white p-6 shadow rounded">
        @csrf
        <input type="text" name="title" placeholder="Judul" required class="border rounded p-2">
        <input type="text" name="subtitle" placeholder="Subjudul" class="border rounded p-2">
        <input type="number" name="order" placeholder="Urutan (contoh: 1)" class="border rounded p-2">
        <input type="file" name="image" required class="border rounded p-2">
        <button type="submit" class="bg-blue-600 text-white p-2 rounded">Simpan</button>
    </form>
</div>
@endsection
