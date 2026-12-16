@extends('layouts.admin')
@section('content')
<div class="p-6 max-w-xl">
    <h1 class="text-2xl font-bold mb-4">Tambah Testimoni</h1>
    <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4 bg-white p-6 shadow rounded">
        @csrf
        <input type="text" name="name" placeholder="Nama" required class="border rounded p-2">
        <input type="text" name="position" placeholder="Jabatan / Program Studi" class="border rounded p-2">
        <textarea name="content" placeholder="Isi testimoni" required class="border rounded p-2"></textarea>
        <input type="file" name="image" class="border rounded p-2">
        <button type="submit" class="bg-blue-600 text-white p-2 rounded">Simpan</button>
    </form>
</div>
@endsection
