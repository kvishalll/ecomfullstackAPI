@extends('layouts.admin')

@section('title', 'Edit Music')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">✏️ Edit Music</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
            <ul class="list-disc pl-6">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('uploads.update', $upload->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-2 font-semibold">Current Thumbnail</label>
            <img src="{{ asset('storage/' . $upload->music_thumbnail) }}" class="w-24 h-24 rounded object-cover mb-2">
            <input type="file" name="music_thumbnail" class="w-full border px-4 py-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block mb-2 font-semibold">Title</label>
            <input type="text" name="title" value="{{ old('title', $upload->title) }}" class="w-full border px-4 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-2 font-semibold">Replace Music File</label>
            <a href="{{ asset('storage/' . $upload->music_file) }}" class="text-blue-600 underline mb-2 block" target="_blank">Download Current</a>
            <input type="file" name="music_file" class="w-full border px-4 py-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block mb-2 font-semibold">Description</label>
            <textarea name="description" rows="4" class="w-full border px-4 py-2 rounded">{{ old('description', $upload->description) }}</textarea>
        </div>

        <div class="mt-6">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
            <a href="{{ route('uploads.index') }}" class="ml-3 text-gray-600 hover:underline">Cancel</a>
        </div>
    </form>
</div>
@endsection