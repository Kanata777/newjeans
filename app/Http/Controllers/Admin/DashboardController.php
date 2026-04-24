<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Album;
use App\Models\Song;
use App\Models\Member;
use App\Models\User;

/**
 * DashboardController (Admin)
 * Mengelola halaman dashboard admin
 * Menampilkan statistik dan data terbaru
 */
class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard admin
     * Menghitung total data dari semua tabel
     * dan menampilkan 5 announcement terbaru
     */
    public function index()
    {
        // Hitung total data masing-masing
        $totalAnnouncements = Announcement::count();
        $totalAlbums = Album::count();
        $totalSongs = Song::count();
        $totalMembers = Member::count();
        $totalUsers = User::where('is_admin', 0)->count();

        // Ambil 5 announcement terbaru untuk ditampilkan di dashboard
        $latestAnnouncements = Announcement::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalAnnouncements',
            'totalAlbums',
            'totalSongs',
            'totalMembers',
            'totalUsers',
            'latestAnnouncements'
        ));
    }
}
