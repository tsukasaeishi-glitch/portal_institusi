@extends('layouts.admin')
@section('content')
<div class="p-6 max-w-xl">
    <h1 class="text-2xl font-bold mb-4">Edit Pengguna</h1>
    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="flex flex-col gap-4 bg-white p-6 shadow rounded">
        @csrf @method('PUT')
        <input type="text" name="name" value="{{ $user->name }}" required class="border rounded p-2">
        <input type="email" name="email" value="{{ $user->email }}" required class="border rounded p-2">
        <input type="password" name="password" placeholder="Kata sandi baru (opsional)" class="border rounded p-2">
        <select name="role" class="border rounded p-2">
            <option value="editor" {{ $user->role === 'editor' ? 'selected' : '' }}>Editor</option>
            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
        </select>
        <button type="submit" class="bg-blue-600 text-white p-2 rounded">Perbarui</button>
    </form>
</div>
@endsection
