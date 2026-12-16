@extends('layouts.admin')
@section('content')
<div class="p-6 max-w-xl">
    <h1 class="text-2xl font-bold mb-4">Edit Testimoni</h1>
    <form action="{{ route('admin.testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4 bg-white p-6 shadow rounded">
        @csrf @method('PUT')
        <input type="text" name="name" value="{{ $testimonial->name }}" required class="border rounded p-2">
        <input type="text" name="position" value="{{ $testimonial->position }}" class="border rounded p-2">
        <textarea name="content" required class="border rounded p-2">{{ $testimonial->content }}</textarea>
        <input type="file" name="image" class="border rounded p-2">
        <button type="submit" class="bg-blue-600 text-white p-2 rounded">Perbarui</button>
    </form>
</div>
@endsection
