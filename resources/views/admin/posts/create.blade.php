@extends('layouts.admin')
@section('content')
<h1>Tambah Berita</h1>
<form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="text" name="title" placeholder="Judul" required>
    <textarea name="content" placeholder="Konten" required></textarea>
    <select name="type">
        <option value="news">Berita</option>
        <option value="announcement">Pengumuman</option>
    </select>
    <input type="file" name="image">
    <button type="submit">Simpan</button>
</form>
@endsection
