@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h1 class="text-3xl font-bold text-yellow-400 mb-8">Dashboard</h1>

<!-- Stats -->
<div class="grid grid-cols-5 gap-6 mb-10">
    <div class="bg-zinc-900 rounded-xl p-6 border border-zinc-700 hover:border-yellow-400 transition">
        <p class="text-gray-400 text-sm">Announcements</p>
        <p class="text-4xl font-bold text-yellow-400 mt-2">{{ $totalAnnouncements }}</p>
    </div>
    <div class="bg-zinc-900 rounded-xl p-6 border border-zinc-700 hover:border-yellow-400 transition">
        <p class="text-gray-400 text-sm">Albums</p>
        <p class="text-4xl font-bold text-yellow-400 mt-2">{{ $totalAlbums }}</p>
    </div>
    <div class="bg-zinc-900 rounded-xl p-6 border border-zinc-700 hover:border-yellow-400 transition">
        <p class="text-gray-400 text-sm">Songs</p>
        <p class="text-4xl font-bold text-yellow-400 mt-2">{{ $totalSongs }}</p>
    </div>
    <div class="bg-zinc-900 rounded-xl p-6 border border-zinc-700 hover:border-yellow-400 transition">
        <p class="text-gray-400 text-sm">Members</p>
        <p class="text-4xl font-bold text-yellow-400 mt-2">{{ $totalMembers }}</p>
    </div>
    <div class="bg-zinc-900 rounded-xl p-6 border border-zinc-700 hover:border-yellow-400 transition">
        <p class="text-gray-400 text-sm">Users</p>
        <p class="text-4xl font-bold text-yellow-400 mt-2">{{ $totalUsers }}</p>
    </div>
</div>

<!-- Latest Announcements -->
<div class="bg-zinc-900 rounded-xl border border-zinc-700 overflow-hidden">
    <div class="px-6 py-4 border-b border-zinc-700 flex justify-between items-center">
        <h2 class="text-xl font-bold text-white">Latest Announcements</h2>
        <a href="/admin/announcements" class="text-yellow-400 hover:underline text-sm">View all →</a>
    </div>
    <table class="w-full">
        <thead class="bg-zinc-800">
            <tr>
                <th class="text-left px-6 py-3 text-gray-400">Title</th>
                <th class="text-left px-6 py-3 text-gray-400">Date</th>
                <th class="text-left px-6 py-3 text-gray-400">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($latestAnnouncements as $item)
            <tr class="border-t border-zinc-700 hover:bg-zinc-800 transition">
                <td class="px-6 py-4 text-white">{{ $item->title }}</td>
                <td class="px-6 py-4 text-gray-400">{{ $item->created_at->format('d M Y') }}</td>
                <td class="px-6 py-4">
                    <a href="/admin/announcements/{{ $item->id }}/edit"
                        class="text-yellow-400 hover:underline text-sm">Edit</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="px-6 py-8 text-center text-gray-500">Belum ada announcement</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection