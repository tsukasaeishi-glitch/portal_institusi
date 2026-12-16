@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Dashboard Admin</h1>
    <p class="mb-6">Selamat datang, {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-4 shadow rounded">
            <h2 class="font-semibold text-lg">Total Berita / Pengumuman</h2>
            <p class="text-3xl font-bold mt-2">{{ \App\Models\Post::count() }}</p>
        </div>
        <div class="bg-white p-4 shadow rounded">
            <h2 class="font-semibold text-lg">Program Studi</h2>
            <p class="text-3xl font-bold mt-2">{{ \App\Models\StudyProgram::count() }}</p>
        </div>
        <div class="bg-white p-4 shadow rounded">
            <h2 class="font-semibold text-lg">Fasilitas Kampus</h2>
            <p class="text-3xl font-bold mt-2">{{ \App\Models\Facility::count() }}</p>
        </div>
    </div>
</div>
@endsection
