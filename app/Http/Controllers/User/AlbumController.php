<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Album;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::latest()->paginate(6);
        return view('user.albums.index', compact('albums'));
    }

    public function show($id)
    {
        $album = Album::with('songs')->findOrFail($id);
        return view('user.albums.show', compact('album'));
    }
}
