<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Favorite;
use App\Models\Song;
use App\Models\Album;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $favoriteSongs = Favorite::where('user_id', $user->id)
            ->where('favoriteable_type', Song::class)
            ->with('favoriteable.album')
            ->latest()
            ->get();

        $favoriteAlbums = Favorite::where('user_id', $user->id)
            ->where('favoriteable_type', Album::class)
            ->with('favoriteable')
            ->latest()
            ->get();

        $favoriteMembers = Favorite::where('user_id', $user->id)
            ->where('favoriteable_type', \App\Models\Member::class)
            ->with('favoriteable')
            ->latest()
            ->get();

        return view('user.profile', compact('favoriteSongs', 'favoriteAlbums', 'favoriteMembers'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user = auth()->user();

        $avatarPath = $user->avatar;
        if ($request->hasFile('avatar')) {
            if ($avatarPath) Storage::disk('public')->delete($avatarPath);
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        $user->name = $request->name;
        $user->bio = $request->bio;
        $user->avatar = $avatarPath;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect('/profile')->with('success', 'Profile berhasil diupdate!');
    }
}
