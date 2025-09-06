<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Upload;
use App\Models\Playlist;
use Illuminate\Support\Facades\Auth;

class MusicController extends Controller
{
    public function index()
    {
        $uploads = Upload::latest()->get();
        return view('user.music.index', compact('uploads'));
    }

    public function showPlaylist()
{
    $user = Auth::user();

    $playlists = $user->playlists()->with('songs')->get();

    $playlists->each(function ($playlist) {
        $playlist->songs->transform(function ($s) {
            return [
                'id' => $s->id,
                'title' => $s->title,
                'description' => $s->description,
                'audio_url' => asset('storage/' . ltrim($s->music_file, '/')),
                'thumbnail_url' => asset('storage/' . ltrim($s->music_thumbnail, '/')),
                'duration' => $s->duration ?? '3:00'
            ];
        });
    });

    $songData = $playlists->first()?->songs ?? collect();

    $likedSongIds = $user->likedSongs()->pluck('upload_id')->toArray();

    return view('user.music.playlist', [
        'playlists'     => $playlists,
        'songData'      => $songData,
        'likedSongIds'  => $likedSongIds
    ]);
}


    public function addToPlaylist(Request $request)
    {
        $request->validate([
            'playlist_id' => 'required|exists:playlists,id',
            'upload_id'   => 'required|exists:uploads,id',
        ]);

        $playlist = Playlist::where('user_id', Auth::id())
            ->where('id', $request->playlist_id)
            ->firstOrFail();

        $playlist->songs()->syncWithoutDetaching([$request->upload_id]);

        return response()->json(['status' => 'song_added']);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'playlist_id' => 'required|exists:playlists,id',
            'upload_id'   => 'required|exists:uploads,id'
        ]);

        $playlist = Playlist::where('user_id', Auth::id())
            ->where('id', $request->playlist_id)
            ->firstOrFail();

        $playlist->songs()->detach($request->upload_id);

        return response()->json(['status' => 'removed']);
    }

    public function clearPlaylist(Request $request)
    {
        $request->validate([
            'playlist_id' => 'required|exists:playlists,id'
        ]);

        $playlist = Playlist::where('user_id', Auth::id())
            ->where('id', $request->playlist_id)
            ->firstOrFail();

        $playlist->songs()->detach();

        return response()->json(['message' => 'Playlist cleared']);
    }

    public function toggleLike(Request $request)
{
    $request->validate([
        'upload_id' => 'required|exists:uploads,id',
    ]);

    $user = Auth::user();

    if ($user->likedSongs()->where('upload_id', $request->upload_id)->exists()) {
        $user->likedSongs()->detach($request->upload_id);
        return response()->json(['status' => 'unliked']);
    } else {
        $user->likedSongs()->attach($request->upload_id);
        return response()->json(['status' => 'liked']);
    }
}

public function getLikedSongs()
{
    $songs = Auth::user()->likedSongs()
        ->get()
        ->map(function ($s) {
            return [
                'id' => $s->id,
                'title' => $s->title,
                'description' => $s->description,
                'audio_url' => asset('storage/' . ltrim($s->music_file, '/')),
                'thumbnail_url' => asset('storage/' . ltrim($s->music_thumbnail, '/')),
                'duration' => $s->duration ?? '3:00'
            ];
        });

    return response()->json($songs);
}

public function saved()
{
    $songs = Upload::whereHas('likes', function ($q) {
        $q->where('user_id', auth()->id());
    })
    ->get()
    ->map(function ($s) {
        return [
            'id' => $s->id,
            'title' => $s->title,
            'description' => $s->description,
            'audio_url' => asset('storage/' . ltrim($s->music_file, '/')),
            'thumbnail_url' => asset('storage/' . ltrim($s->music_thumbnail, '/')),
            'duration' => $s->duration ?? '3:00'
        ];
    });

    return view('user.music.saved', compact('songs'));
}

public function savedJson()
{
    $songs = Upload::whereHas('likes', function ($q) {
        $q->where('user_id', auth()->id());
    })
    ->get()
    ->map(function ($s) {
        return [
            'id' => $s->id,
            'title' => $s->title,
            'description' => $s->description,
            'audio_url' => asset('storage/' . ltrim($s->music_file, '/')),
            'thumbnail_url' => asset('storage/' . ltrim($s->music_thumbnail, '/')),
            'duration' => $s->duration ?? '3:00'
        ];
    });

    return response()->json($songs);
}

}