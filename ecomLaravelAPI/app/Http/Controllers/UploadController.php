<?php

namespace App\Http\Controllers;

use App\Models\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    public function index()
    {
        $uploads = Upload::latest()->paginate(4)->withQueryString();

        return view('admin.uploads.index', compact('uploads'));
    }

    public function create()
    {
        return view('admin.uploads.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'music_file' => 'required|file|mimes:mp3,wav|max:20000',
        'music_thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $musicPath = $request->file('music_file')->store('music', 'public');
    $thumbnailPath = $request->file('music_thumbnail')->store('thumbnails', 'public');

    Upload::create([
        'title' => $request->title,
        'description' => $request->description,
        'music_file' => $musicPath,
        'music_thumbnail' => $thumbnailPath,
    ]);

    return redirect()->route('uploads.index')->with('success', 'Music uploaded successfully.');
}


    public function edit(Upload $upload)
    {
        return view('admin.uploads.edit', compact('upload'));
    }

    public function update(Request $request, Upload $upload)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'music_thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'music_file' => 'nullable|mimes:mp3,wav|max:20000',
    ]);

    if ($request->hasFile('music_thumbnail')) {
        Storage::disk('public')->delete($upload->music_thumbnail);
        $upload->music_thumbnail = $request->file('music_thumbnail')->store('thumbnails', 'public');
    }

    if ($request->hasFile('music_file')) {
        Storage::disk('public')->delete($upload->music_file);
        $upload->music_file = $request->file('music_file')->store('music', 'public');
    }

    $upload->title = $validated['title'];
    $upload->description = $request->input('description');
    $upload->save();

    return redirect()->route('uploads.index')->with('success', 'Music updated successfully.');
}

    public function destroy(Upload $upload)
{
    Storage::disk('public')->delete([$upload->music_thumbnail, $upload->music_file]);
    $upload->delete();

    return redirect()->route('uploads.index')->with('success', 'Music deleted successfully.');
}

    public function destroyMultiple(Request $request)
    {
        $ids = $request->input('selected');

        if (is_array($ids)) {
            $uploads = Upload::whereIn('id', $ids)->get();

            foreach ($uploads as $upload) {
                Storage::disk('public')->delete([$upload->music_thumbnail, $upload->music_file]);
                $upload->delete();
            }
            return back()->with('success', 'Selected uploads deleted successfully.');
        }

        return back()->with('error', 'No uploads selected.');
    }
}
