<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Models\Album;
use App\Models\Member;

/**
 * HomeController
 * Mengelola halaman utama untuk pengguna (user side)
 * Menampilkan data terbaru dari announcements, albums, dan members
 */
class HomeController extends Controller
{
    /**
     * Menampilkan halaman home user
     * Mengambil 3 announcement terbaru, 4 album terbaru, dan semua member
     */
    public function index()
    {
        // Ambil 3 announcement terbaru
        $announcements = Announcement::latest()->take(3)->get();

        // Ambil 4 album terbaru
        $albums = Album::latest()->take(4)->get();

        // Ambil semua member
        $members = Member::all();

        return view('user.home', compact('announcements', 'albums', 'members'));
    }
}
