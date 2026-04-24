<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Song;
use App\Models\Album;

class SongController extends Controller
{
    public function index()
    {
        $songs = Song::with('album')->latest()->paginate(12);
        return view('user.songs.index', compact('songs'));
    }

    public function show($id)
    {
        $song = Song::with('album')->findOrFail($id);
        return view('user.songs.show', compact('song'));
    }
}
