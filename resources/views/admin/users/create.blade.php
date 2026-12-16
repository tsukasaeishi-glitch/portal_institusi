@extends('layouts.admin')
@section('content')
<div class="p-6 max-w-xl">
    <h1 class="text-2xl font-bold mb-4">Tambah Pengguna</h1>
    <form action="{{ route('admin.users.store') }}" method="POST" class="flex flex-col gap-4 bg-white p-6 shadow rounded">
        @csrf
        <input type="text" name="name" placeholder="Nama" required class="border rounded p-2">
        <input type="email" name="email" placeholder="Email" required class="border rounded p-2">
        <input type="password" name="password" placeholder="Kata sandi (min. 8 karakter)" required class="border rounded p-2">
        <select name="role" class="border rounded p-2">
            <option value="editor">Editor</option>
            <option value="admin">Admin</option>
        </select>
        <button type="submit" class="bg-blue-600 text-white p-2 rounded">Simpan</button>
    </form>
</div>
@endsection
