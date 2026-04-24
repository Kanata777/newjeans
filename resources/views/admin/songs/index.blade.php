@extends('layouts.admin')

@section('title', 'Songs')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-yellow-400">Songs</h1>
    <a href="/admin/songs/create"
        class="bg-yellow-400 hover:bg-yellow-300 text-black font-bold px-6 py-2 rounded-lg transition">
        + Add New
    </a>
</div>

@if(session('success'))
<div class="bg-green-500/20 border border-green-500 text-green-400 px-4 py-3 rounded-lg mb-6">
    {{ session('success') }}
</div>
@endif

<div class="bg-zinc-900 rounded-xl border border-zinc-700 overflow-hidden">
    <table class="w-full">
        <thead class="bg-zinc-800">
            <tr>
                <th class="text-left px-6 py-4 text-gray-400">No</th>
                <th class="text-left px-6 py-4 text-gray-400">Cover</th>
                <th class="text-left px-6 py-4 text-gray-400">Title</th>
                <th class="text-left px-6 py-4 text-gray-400">Album</th>
                <th class="text-left px-6 py-4 text-gray-400">Track</th>
                <th class="text-left px-6 py-4 text-gray-400">Duration</th>
                <th class="text-left px-6 py-4 text-gray-400">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($songs as $item)
            <tr class="border-t border-zinc-700 hover:bg-zinc-800 transition">
                <td class="px-6 py-4 text-gray-300">{{ $loop->iteration }}</td>
                <td class="px-6 py-4">
                    @if($item->cover)
                    <img src="{{ asset('storage/'.$item->cover) }}" class="w-16 h-16 object-cover rounded-lg">
                    @else
                    <span class="text-gray-500">No cover</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-white">{{ $item->title }}</td>
                <td class="px-6 py-4 text-gray-300">{{ $item->album->title ?? '-' }}</td>
                <td class="px-6 py-4 text-gray-300">{{ $item->track_number ?? '-' }}</td>
                <td class="px-6 py-4 text-gray-300">{{ $item->duration ?? '-' }}</td>
                <td class="px-6 py-4">
                    <div class="flex gap-2">
                        <a href="/admin/songs/{{ $item->id }}/edit"
                            class="bg-blue-500 hover:bg-blue-400 text-white px-3 py-1 rounded-lg text-sm transition">
                            Edit
                        </a>
                        <form method="POST" action="/admin/songs/{{ $item->id }}"
                            onsubmit="return confirm('Yakin hapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-red-500 hover:bg-red-400 text-white px-3 py-1 rounded-lg text-sm transition">
                                Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-8 text-center text-gray-500">Belum ada song</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $songs->links() }}
</div>
@endsection