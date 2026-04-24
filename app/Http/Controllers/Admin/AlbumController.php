<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::latest()->paginate(10);
        return view('admin.albums.index', compact('albums'));
    }

    public function create()
    {
        return view('admin.albums.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'release_date' => 'nullable|date',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('albums', 'public');
        }

        Album::create([
            'title' => $request->title,
            'description' => $request->description,
            'release_date' => $request->release_date,
            'cover' => $coverPath,
        ]);

        return redirect('/admin/albums')->with('success', 'Album berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $album = Album::findOrFail($id);
        return view('admin.albums.edit', compact('album'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'release_date' => 'nullable|date',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $album = Album::findOrFail($id);

        $coverPath = $album->cover;
        if ($request->hasFile('cover')) {
            if ($coverPath) Storage::disk('public')->delete($coverPath);
            $coverPath = $request->file('cover')->store('albums', 'public');
        }

        $album->update([
            'title' => $request->title,
            'description' => $request->description,
            'release_date' => $request->release_date,
            'cover' => $coverPath,
        ]);

        return redirect('/admin/albums')->with('success', 'Album berhasil diupdate!');
    }

    public function destroy($id)
    {
        $album = Album::findOrFail($id);
        if ($album->cover) Storage::disk('public')->delete($album->cover);
        $album->delete();
        return redirect('/admin/albums')->with('success', 'Album berhasil dihapus!');
    }
}
