@extends('layouts.admin')
@section('content')
<h1>Edit Berita</h1>
<form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <input type="text" name="title" value="{{ $post->title }}" required>
    <textarea name="content" required>{{ $post->content }}</textarea>
    <select name="type">
        <option value="news" {{ $post->type == 'news' ? 'selected' : '' }}>Berita</option>
        <option value="announcement" {{ $post->type == 'announcement' ? 'selected' : '' }}>Pengumuman</option>
    </select>
    <input type="file" name="image">
    <button type="submit">Perbarui</button>
</form>
@endsection
