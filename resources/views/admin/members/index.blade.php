@extends('layouts.admin')

@section('title', 'Members')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-yellow-400">Members</h1>
    <a href="/admin/members/create"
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
                <th class="text-left px-6 py-4 text-gray-400">Photo</th>
                <th class="text-left px-6 py-4 text-gray-400">Name</th>
                <th class="text-left px-6 py-4 text-gray-400">Stage Name</th>
                <th class="text-left px-6 py-4 text-gray-400">Position</th>
                <th class="text-left px-6 py-4 text-gray-400">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($members as $item)
            <tr class="border-t border-zinc-700 hover:bg-zinc-800 transition">
                <td class="px-6 py-4 text-gray-300">{{ $loop->iteration }}</td>
                <td class="px-6 py-4">
                    @if($item->photo)
                    <img src="{{ asset('storage/'.$item->photo) }}" class="w-16 h-16 object-cover rounded-full">
                    @else
                    <div class="w-16 h-16 bg-zinc-700 rounded-full flex items-center justify-center text-gray-500">?</div>
                    @endif
                </td>
                <td class="px-6 py-4 text-white">{{ $item->name }}</td>
                <td class="px-6 py-4 text-gray-300">{{ $item->stage_name }}</td>
                <td class="px-6 py-4 text-gray-300">{{ $item->position }}</td>
                <td class="px-6 py-4">
                    <div class="flex gap-2">
                        <a href="/admin/members/{{ $item->id }}/edit"
                           class="bg-blue-500 hover:bg-blue-400 text-white px-3 py-1 rounded-lg text-sm transition">
                            Edit
                        </a>
                        <form method="POST" action="/admin/members/{{ $item->id }}"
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
                <td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada member</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $members->links() }}
</div>
@endsection