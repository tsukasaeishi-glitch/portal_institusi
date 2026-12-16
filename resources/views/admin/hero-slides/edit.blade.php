@extends('layouts.admin')
@section('content')
<div class="p-6 max-w-xl">
    <h1 class="text-2xl font-bold mb-4">Edit Slide</h1>
    <form action="{{ route('admin.hero-slides.update', $heroSlide->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4 bg-white p-6 shadow rounded">
        @csrf @method('PUT')
        <input type="text" name="title" value="{{ $heroSlide->title }}" required class="border rounded p-2">
        <input type="text" name="subtitle" value="{{ $heroSlide->subtitle }}" class="border rounded p-2">
        <input type="number" name="order" value="{{ $heroSlide->order }}" class="border rounded p-2">
        <input type="file" name="image" class="border rounded p-2">
        <button type="submit" class="bg-blue-600 text-white p-2 rounded">Perbarui</button>
    </form>
</div>
@endsection
