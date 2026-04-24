<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Favorite;
use App\Models\Song;
use App\Models\Album;

/**
 * BunniesController
 * Mengelola halaman komunitas fans (Bunnies)
 * User dapat melihat profil publik sesama fans
 */
class BunniesController extends Controller
{
    /**
     * Menampilkan daftar semua user (fans)
     */
    public function index()
    {
        $bunnies = User::where('is_admin', 0)
            ->withCount(['favorites as fav_songs' => function ($q) {
                $q->where('favoriteable_type', Song::class);
            }])
            ->withCount(['favorites as fav_albums' => function ($q) {
                $q->where('favoriteable_type', Album::class);
            }])
            ->withCount(['favorites as fav_members' => function ($q) {
                $q->where('favoriteable_type', \App\Models\Member::class);
            }])
            ->latest()
            ->paginate(12);

        return view('admin.bunnies.index', compact('bunnies'));
    }

    /**
     * Menampilkan profil publik user lain
     */
    public function show($id)
    {
        $bunny = User::where('is_admin', 0)->findOrFail($id);

        $favoriteSongs = Favorite::where('user_id', $id)
            ->where('favoriteable_type', Song::class)
            ->with('favoriteable.album')
            ->latest()
            ->get();

        $favoriteAlbums = Favorite::where('user_id', $id)
            ->where('favoriteable_type', Album::class)
            ->with('favoriteable')
            ->latest()
            ->get();

        $favoriteMembers = Favorite::where('user_id', $id)
            ->where('favoriteable_type', \App\Models\Member::class)
            ->with('favoriteable')
            ->latest()
            ->get();

        return view('admin.bunnies.show', compact('bunny', 'favoriteSongs', 'favoriteAlbums', 'favoriteMembers'));
    }
}
