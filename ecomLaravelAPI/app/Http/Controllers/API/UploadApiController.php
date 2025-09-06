<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UploadApiController extends Controller
{
    public function index()
    {
        $uploads = Upload::latest()->get();
        return response()->json([
            'success' => true,
            'data' => $uploads
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'music_file' => 'required|file|mimes:mp3,wav',
            'music_thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif',
        ]);

        $musicPath = $request->file('music_file')->store('music', 'public');
        $thumbnailPath = $request->file('music_thumbnail')->store('thumbnails', 'public');

        $upload = Upload::create([
            'title' => $request->title,
            'description' => $request->description,
            'music_file' => $musicPath,
            'music_thumbnail' => $thumbnailPath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Music uploaded successfully.',
            'data' => $upload
        ], 201);
    }

    public function show($id)
    {
        $upload = Upload::find($id);

        if (!$upload) {
            return response()->json([
                'success' => false,
                'message' => 'Upload not found.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $upload
        ]);
    }

public function update(Request $request, $id)
{
    $upload = Upload::find($id);

    if (!$upload) {
        return response()->json([
            'success' => false,
            'message' => 'Upload not found.'
        ], 404);
    }

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'music_thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'music_file' => 'nullable|mimes:mp3,wav|max:10000',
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

    return response()->json([
        'success' => true,
        'message' => 'Music updated successfully.',
        'data' => $upload
    ]);
}

    public function destroy($id)
    {
        $upload = Upload::find($id);

        if (!$upload) {
            return response()->json([
                'success' => false,
                'message' => 'Upload not found.'
            ], 404);
        }

        Storage::disk('public')->delete([$upload->music_thumbnail, $upload->music_file]);
        $upload->delete();

        return response()->json([
            'success' => true,
            'message' => 'Music deleted successfully.'
        ]);
    }

    public function destroyMultiple(Request $request)
    {
        $ids = $request->input('selected');

        if (!is_array($ids) || empty($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'No uploads selected.'
            ], 400);
        }

        $uploads = Upload::whereIn('id', $ids)->get();

        foreach ($uploads as $upload) {
            Storage::disk('public')->delete([$upload->music_thumbnail, $upload->music_file]);
            $upload->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Selected uploads deleted successfully.'
        ]);
    }
}
