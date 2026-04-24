<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Song;
use App\Models\Album;
use Illuminate\Http\Request;

/**
 * FavoriteController
 * Mengelola fitur favorit user
 * User dapat menyimpan lagu & album favorit
 */
class FavoriteController extends Controller
{
    /**
     * Toggle favorite song
     * Jika sudah favorit -> hapus, jika belum -> tambah
     */
    public function toggleSong($id)
    {
        $song = Song::findOrFail($id);
        $userId = auth()->id();

        $favorite = Favorite::where('user_id', $userId)
            ->where('favoriteable_id', $id)
            ->where('favoriteable_type', Song::class)
            ->first();

        if ($favorite) {
            $favorite->delete();
            $status = 'removed';
        } else {
            Favorite::create([
                'user_id' => $userId,
                'favoriteable_id' => $id,
                'favoriteable_type' => Song::class,
            ]);
            $status = 'added';
        }

        return response()->json(['status' => $status]);
    }

    /**
     * Toggle favorite album
     */
    public function toggleAlbum($id)
    {
        $album = Album::findOrFail($id);
        $userId = auth()->id();

        $favorite = Favorite::where('user_id', $userId)
            ->where('favoriteable_id', $id)
            ->where('favoriteable_type', Album::class)
            ->first();

        if ($favorite) {
            $favorite->delete();
            $status = 'removed';
        } else {
            Favorite::create([
                'user_id' => $userId,
                'favoriteable_id' => $id,
                'favoriteable_type' => Album::class,
            ]);
            $status = 'added';
        }

        return response()->json(['status' => $status]);
    }
    public function toggleMember($id)
    {
        $member = \App\Models\Member::findOrFail($id);
        $userId = auth()->id();

        $favorite = Favorite::where('user_id', $userId)
            ->where('favoriteable_id', $id)
            ->where('favoriteable_type', \App\Models\Member::class)
            ->first();

        if ($favorite) {
            $favorite->delete();
            $status = 'removed';
        } else {
            Favorite::create([
                'user_id' => $userId,
                'favoriteable_id' => $id,
                'favoriteable_type' => \App\Models\Member::class,
            ]);
            $status = 'added';
        }

        return response()->json(['status' => $status]);
    }
}
