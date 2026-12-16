@extends('layouts.admin')
@section('content')
<h1>Kelola Berita</h1>
<a href="{{ route('admin.posts.create') }}">Tambah Berita</a>
<table>
    @foreach($posts as $post)
    <tr>
        <td>{{ $post->title }}</td>
        <td>
            <a href="{{ route('admin.posts.edit', $post->id) }}">Edit</a>
            <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST">
                @csrf @method('DELETE')
                <button>Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
