@extends('layouts.admin')
@section('title', 'Music Uploads')
@section('content')

<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between mb-6">
        <h1 class="text-2xl font-bold">🎵 All Music Uploads</h1>
        <a href="{{ route('uploads.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Add New Music</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('uploads.destroyMultiple') }}">
        @csrf
        @method('DELETE')

        <table class="min-w-full bg-white shadow rounded overflow-hidden">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3"><input type="checkbox" id="select-all"></th>
                    <th class="p-3">Thumbnail</th>
                    <th class="p-3">Title</th>
                    <th class="p-3">Music</th>
                    <th class="p-3">Description</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($uploads as $upload)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3"><input type="checkbox" name="selected[]" value="{{ $upload->id }}"></td>
                        <td class="p-3">
                            <img src="{{ asset('storage/' . $upload->music_thumbnail) }}" class="w-16 h-16 rounded object-cover" />
                        </td>
                        <td class="p-3">{{ $upload->title }}</td>
                        <td class="p-3">
                            <audio controls class="w-40">
                                <source src="{{ asset('storage/' . $upload->music_file) }}" type="audio/mpeg">
                            </audio>
                        </td>
                        <td class="p-3">{{ Str::limit($upload->description, 50) }}</td>
                        <td class="p-3 space-x-2">
                            <a href="{{ route('uploads.edit', $upload->id) }}" class="text-yellow-600">Edit</a>
                            <form method="POST" action="{{ route('uploads.destroy', $upload->id) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure?')" class="text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-gray-500 p-4">No music uploaded yet.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4 flex justify-center">
            {{ $uploads->withQueryString()->links() }}
        </div>

        <div class="mt-4">
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700" onclick="return confirm('Delete selected items?')">Delete Selected</button>
        </div>
    </form>
</div>

<script>
document.getElementById('select-all').addEventListener('click', function () {
    document.querySelectorAll('input[name="selected[]"]').forEach(cb => cb.checked = this.checked);
});
</script>

@endsection