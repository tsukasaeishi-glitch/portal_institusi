@extends('layouts.admin')
@section('content')
<div class="p-6 max-w-xl">
    <h1 class="text-2xl font-bold mb-4">Edit Program Studi</h1>
    <form action="{{ route('admin.study-programs.update', $studyProgram->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4 bg-white p-6 shadow rounded">
        @csrf @method('PUT')
        <div>
            <label>Nama</label>
            <input type="text" name="name" value="{{ $studyProgram->name }}" required class="w-full border rounded p-2">
        </div>
        <div>
            <label>Jenjang</label>
            <input type="text" name="degree" value="{{ $studyProgram->degree }}" class="w-full border rounded p-2">
        </div>
        <div>
            <label>Akreditasi</label>
            <input type="text" name="accreditation" value="{{ $studyProgram->accreditation }}" class="w-full border rounded p-2">
        </div>
        <div>
            <label>Deskripsi</label>
            <textarea name="description" required class="w-full border rounded p-2">{{ $studyProgram->description }}</textarea>
        </div>
        <div>
            <label>Gambar Baru (Opsional)</label>
            <input type="file" name="image" class="w-full border rounded p-2">
        </div>
        <button type="submit" class="bg-blue-600 text-white p-2 rounded">Perbarui</button>
    </form>
</div>
@endsection
