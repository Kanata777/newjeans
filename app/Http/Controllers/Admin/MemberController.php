<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::latest()->paginate(10);
        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'stage_name' => 'required|string|max:255',
            'birthdate' => 'required|date',
            'nationality' => 'required|string',
            'position' => 'required|string',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('members', 'public');
        }

        Member::create([
            'name' => $request->name,
            'stage_name' => $request->stage_name,
            'birthdate' => $request->birthdate,
            'nationality' => $request->nationality,
            'position' => $request->position,
            'bio' => $request->bio,
            'photo' => $photoPath,
        ]);

        return redirect('/admin/members')->with('success', 'Member berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $member = Member::findOrFail($id);
        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'stage_name' => 'required|string|max:255',
            'birthdate' => 'required|date',
            'nationality' => 'required|string',
            'position' => 'required|string',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $member = Member::findOrFail($id);

        $photoPath = $member->photo;
        if ($request->hasFile('photo')) {
            if ($photoPath) Storage::disk('public')->delete($photoPath);
            $photoPath = $request->file('photo')->store('members', 'public');
        }

        $member->update([
            'name' => $request->name,
            'stage_name' => $request->stage_name,
            'birthdate' => $request->birthdate,
            'nationality' => $request->nationality,
            'position' => $request->position,
            'bio' => $request->bio,
            'photo' => $photoPath,
        ]);

        return redirect('/admin/members')->with('success', 'Member berhasil diupdate!');
    }

    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        if ($member->photo) Storage::disk('public')->delete($member->photo);
        $member->delete();
        return redirect('/admin/members')->with('success', 'Member berhasil dihapus!');
    }
}
