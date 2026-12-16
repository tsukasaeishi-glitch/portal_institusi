@extends('layouts.admin')
@section('content')
<div class="p-6 max-w-xl">
    <h1 class="text-2xl font-bold mb-4">Edit Tautan</h1>
    <form action="{{ route('admin.site-links.update', $siteLink->id) }}" method="POST" class="flex flex-col gap-4 bg-white p-6 shadow rounded">
        @csrf @method('PUT')
        <input type="text" name="label" value="{{ $siteLink->label }}" required class="border rounded p-2">
        <input type="url" name="url" value="{{ $siteLink->url }}" required class="border rounded p-2">
        <input type="number" name="order" value="{{ $siteLink->order }}" class="border rounded p-2">
        <button type="submit" class="bg-blue-600 text-white p-2 rounded">Perbarui</button>
    </form>
</div>
@endsection
