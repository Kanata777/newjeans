<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Song;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SongController extends Controller
{
    public function index()
    {
        $songs = Song::with('album')->latest()->paginate(10);
        return view('admin.songs.index', compact('songs'));
    }

    public function create()
    {
        $albums = Album::all();
        return view('admin.songs.create', compact('albums'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'album_id' => 'required|exists:albums,id',
            'title' => 'required|string|max:255',
            'duration' => 'nullable|string',
            'track_number' => 'nullable|integer',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('songs', 'public');
        }

        Song::create([
            'album_id' => $request->album_id,
            'title' => $request->title,
            'duration' => $request->duration,
            'track_number' => $request->track_number,
            'cover' => $coverPath,
        ]);

        return redirect('/admin/songs')->with('success', 'Song berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $song = Song::findOrFail($id);
        $albums = Album::all();
        return view('admin.songs.edit', compact('song', 'albums'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'album_id' => 'required|exists:albums,id',
            'title' => 'required|string|max:255',
            'duration' => 'nullable|string',
            'track_number' => 'nullable|integer',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $song = Song::findOrFail($id);

        $coverPath = $song->cover;
        if ($request->hasFile('cover')) {
            if ($coverPath) Storage::disk('public')->delete($coverPath);
            $coverPath = $request->file('cover')->store('songs', 'public');
        }

        $song->update([
            'album_id' => $request->album_id,
            'title' => $request->title,
            'duration' => $request->duration,
            'track_number' => $request->track_number,
            'cover' => $coverPath,
        ]);

        return redirect('/admin/songs')->with('success', 'Song berhasil diupdate!');
    }

    public function destroy($id)
    {
        $song = Song::findOrFail($id);
        if ($song->cover) Storage::disk('public')->delete($song->cover);
        $song->delete();
        return redirect('/admin/songs')->with('success', 'Song berhasil dihapus!');
    }
}
