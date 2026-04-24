<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * AnnouncementController (Admin)
 * Mengelola CRUD (Create, Read, Update, Delete) untuk data Announcement
 * Mendukung upload gambar menggunakan Laravel Storage
 */
class AnnouncementController extends Controller
{
    /**
     * Menampilkan daftar semua announcement
     * Data diurutkan terbaru dan dipaginasi 10 per halaman
     */
    public function index()
    {
        $announcements = Announcement::latest()->paginate(10);
        return view('admin.announcements.index', compact('announcements'));
    }

    /**
     * Menampilkan form tambah announcement baru
     */
    public function create()
    {
        return view('admin.announcements.create');
    }

    /**
     * Menyimpan announcement baru ke database
     * Jika ada gambar, disimpan ke storage/public/announcements
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload gambar jika ada
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('announcements', 'public');
        }

        // Simpan data ke database
        Announcement::create([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,
        ]);

        return redirect('/admin/announcements')->with('success', 'Announcement berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit announcement
     */
    public function edit($id)
    {
        $announcement = Announcement::findOrFail($id);
        return view('admin.announcements.edit', compact('announcement'));
    }

    /**
     * Mengupdate data announcement di database
     * Jika ada gambar baru, gambar lama dihapus dari storage
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $announcement = Announcement::findOrFail($id);

        // Proses upload gambar baru jika ada
        $imagePath = $announcement->image;
        if ($request->hasFile('image')) {
            // Hapus gambar lama dari storage
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            $imagePath = $request->file('image')->store('announcements', 'public');
        }

        // Update data di database
        $announcement->update([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,
        ]);

        return redirect('/admin/announcements')->with('success', 'Announcement berhasil diupdate!');
    }

    /**
     * Menghapus announcement dari database
     * Gambar terkait juga dihapus dari storage
     */
    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);

        // Hapus gambar dari storage jika ada
        if ($announcement->image) Storage::disk('public')->delete($announcement->image);

        $announcement->delete();
        return redirect('/admin/announcements')->with('success', 'Announcement berhasil dihapus!');
    }
}
