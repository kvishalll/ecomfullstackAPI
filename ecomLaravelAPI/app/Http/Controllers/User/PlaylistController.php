<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Playlist;
use Illuminate\Support\Facades\Auth;

class PlaylistController extends Controller
{
    public function index()
    {
        $playlists = Playlist::where('user_id', Auth::id())
            ->with('songs')
            ->get();

        return response()->json($playlists);
    }

    public function store(Request $request)
    {
        $request->validate([
            'playlist_name' => 'required|string|max:255'
        ]);

        $playlist = Playlist::create([
            'user_id' => Auth::id(),
            'playlist_name' => $request->playlist_name
        ]);

        return response()->json($playlist);
    }

    public function destroy(Playlist $playlist)
    {
        if ($playlist->user_id !== Auth::id()) {
            abort(403);
        }

        $playlist->delete();
        return response()->json(['status' => 'deleted']);
    }

    public function addSong(Request $request)
    {
        $request->validate([
            'playlist_id' => 'required|exists:playlists,id',
            'upload_id'   => 'required|exists:uploads,id'
        ]);

        $playlist = Playlist::where('user_id', Auth::id())
            ->where('id', $request->playlist_id)
            ->firstOrFail();

        $playlist->songs()->syncWithoutDetaching([$request->upload_id]);

        return response()->json([
            'status'    => 'song_added',
            'playlists' => Playlist::where('user_id', Auth::id())->with('songs')->get()
        ]);
    }

    public function showPlaylists()
    {
        $user = Auth::user();

        return view('playlist', [
            'playlists' => $user->playlists()->with('songs')->get(),
            'songData' => $user->playlists()->with('songs')->first()?->songs ?? collect(),
        ]);
    }

    public function update(Request $request, Playlist $playlist)
{
    if ($playlist->user_id !== Auth::id()) {
        abort(403);
    }

    $request->validate([
        'playlist_name' => 'required|string|max:255'
    ]);

    $playlist->update([
        'playlist_name' => $request->playlist_name
    ]);

    return response()->json(['status' => 'updated', 'playlist' => $playlist]);
}


}